<?php

declare(strict_types=1);

namespace App\Services\Document;

use App\Models\AccountsPayable;
use App\Models\AccountsPayablePayment;
use App\Models\AccountsReceivable;
use App\Models\AccountsReceivablePayment;
use App\Models\AuditLog;
use App\Models\DocumentAttachment;
use App\Models\InventoryMovement;
use App\Models\Notification;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use BackedEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class DocumentTimelineService
{
    /** @return array<int, array<string, mixed>> */
    public function timeline(Model $document): array
    {
        $items = [
            ...$this->auditItems($document),
            ...$this->movementItems($document),
            ...$this->paymentItems($document),
            ...$this->attachmentItems($document),
            ...$this->notificationItems($document),
        ];

        usort($items, fn (array $a, array $b): int => strcmp($this->stringValue($b['occurred_at'] ?? null), $this->stringValue($a['occurred_at'] ?? null)));

        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    private function auditItems(Model $document): array
    {
        $items = [];

        foreach (AuditLog::with('user')->where('model_type', $document::class)->where('model_id', $this->modelKey($document))->latest('created_at')->limit(100)->get() as $log) {
            $items[] = [
                'type' => 'audit',
                'title' => $log->description ?: $log->event,
                'description' => $log->action,
                'occurred_at' => $this->dateValue($log->created_at),
                'user' => $log->user?->name,
                'metadata' => ['event' => $log->event, 'module' => $log->module],
            ];
        }

        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    private function movementItems(Model $document): array
    {
        $items = [];

        foreach (InventoryMovement::with('product', 'warehouse', 'user')->where('reference_type', $document::class)->where('reference_id', $this->modelKey($document))->latest('created_at')->limit(100)->get() as $movement) {
            $movementType = $movement->movement_type instanceof BackedEnum ? $movement->movement_type->value : (is_string($movement->movement_type) ? $movement->movement_type : 'movement');
            $productName = is_string($movement->product?->name) ? $movement->product->name : 'Producto';

            $items[] = [
                'type' => 'inventory_movement',
                'title' => 'Movimiento de inventario',
                'description' => $productName.' · '.$movementType,
                'occurred_at' => $this->dateValue($movement->created_at),
                'user' => $movement->user?->name,
                'metadata' => ['quantity' => $movement->quantity, 'warehouse' => $movement->warehouse?->name],
            ];
        }

        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    private function paymentItems(Model $document): array
    {
        if ($document instanceof PurchaseOrder) {
            $account = $document->accountsPayable()->with('payments.user')->first();

            return $account instanceof AccountsPayable ? $this->payablePayments($account) : [];
        }

        if ($document instanceof Sale) {
            $account = $document->accountsReceivable()->with('payments.user')->first();

            return $account instanceof AccountsReceivable ? $this->receivablePayments($account) : [];
        }

        if ($document instanceof AccountsPayable) {
            return $this->payablePayments($document->loadMissing('payments.user'));
        }

        if ($document instanceof AccountsReceivable) {
            return $this->receivablePayments($document->loadMissing('payments.user'));
        }

        return [];
    }

    /** @return array<int, array<string, mixed>> */
    private function payablePayments(AccountsPayable $account): array
    {
        $items = [];

        foreach ($account->payments as $payment) {
            if (! $payment instanceof AccountsPayablePayment) {
                continue;
            }

            $items[] = $this->paymentItem('payment', 'Pago registrado', $payment->reference, $payment->payment_method, $payment->paid_at, $payment->user?->name, (float) $payment->amount);
        }

        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    private function receivablePayments(AccountsReceivable $account): array
    {
        $items = [];

        foreach ($account->payments as $payment) {
            if (! $payment instanceof AccountsReceivablePayment) {
                continue;
            }

            $items[] = $this->paymentItem('collection', 'Cobro registrado', $payment->reference, $payment->payment_method, $payment->paid_at, $payment->user?->name, (float) $payment->amount);
        }

        return $items;
    }

    /** @return array<string, mixed> */
    private function paymentItem(string $type, string $title, mixed $reference, mixed $method, mixed $paidAt, ?string $userName, float $amount): array
    {
        $paymentMethod = is_string($method) ? $method : 'manual';

        return [
            'type' => $type,
            'title' => $title,
            'description' => is_string($reference) && $reference !== '' ? $reference : $paymentMethod,
            'occurred_at' => $this->dateValue($paidAt),
            'user' => $userName,
            'metadata' => ['amount' => $amount, 'payment_method' => $paymentMethod],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function attachmentItems(Model $document): array
    {
        $items = [];

        foreach (DocumentAttachment::with('user')->where('attachable_type', $document::class)->where('attachable_id', $this->modelKey($document))->latest()->get() as $attachment) {
            $items[] = [
                'type' => 'attachment',
                'title' => 'Adjunto documental',
                'description' => $attachment->original_name,
                'occurred_at' => $this->dateValue($attachment->created_at),
                'user' => $attachment->user?->name,
                'metadata' => ['size' => $attachment->size, 'mime_type' => $attachment->mime_type],
            ];
        }

        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    private function notificationItems(Model $document): array
    {
        $items = [];

        foreach (Notification::query()->where('action_url', 'like', '%/'.$this->modelKey($document).'%')->latest()->limit(50)->get() as $notification) {
            $items[] = [
                'type' => 'notification',
                'title' => $notification->title,
                'description' => $notification->message,
                'occurred_at' => $this->dateValue($notification->created_at),
                'user' => null,
                'metadata' => ['level' => $this->enumValue($notification->level), 'category' => $this->enumValue($notification->category)],
            ];
        }

        return $items;
    }

    private function modelKey(Model $document): string
    {
        $key = $document->getKey();

        if (is_string($key) || is_int($key)) {
            return (string) $key;
        }

        throw ValidationException::withMessages(['document_id' => ['Documento inválido.']]);
    }

    private function dateValue(mixed $value): ?string
    {
        if (is_object($value) && method_exists($value, 'toISOString')) {
            $date = $value->toISOString();

            return is_string($date) ? $date : null;
        }

        return is_string($value) ? $value : null;
    }

    private function enumValue(mixed $value): ?string
    {
        if ($value instanceof BackedEnum) {
            return is_string($value->value) ? $value->value : null;
        }

        return is_string($value) ? $value : null;
    }

    private function stringValue(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }
}

import api from '@/lib/axios';
import type { DocumentAttachment, DocumentTimelineItem } from '@/types';

export type DocumentType =
    | 'purchase'
    | 'sale'
    | 'transfer'
    | 'stock-count'
    | 'customer-return'
    | 'supplier-return'
    | 'accounts-payable'
    | 'accounts-receivable'
    | 'payment'
    | 'collection';

export async function fetchDocumentAttachments(
    documentType: DocumentType,
    documentId: string,
): Promise<DocumentAttachment[]> {
    const response = await api.get<{ attachments: DocumentAttachment[] }>(
        `/documents/${documentType}/${documentId}/attachments`,
    );
    return response.data.attachments;
}

export async function uploadDocumentAttachment(
    documentType: DocumentType,
    documentId: string,
    file: File,
    notes?: string,
): Promise<DocumentAttachment> {
    const formData = new FormData();
    formData.append('file', file);
    if (notes) formData.append('notes', notes);
    const response = await api.post<{ attachment: DocumentAttachment }>(
        `/documents/${documentType}/${documentId}/attachments`,
        formData,
        { headers: { 'Content-Type': 'multipart/form-data' } },
    );
    return response.data.attachment;
}

export async function deleteDocumentAttachment(id: string): Promise<void> {
    await api.delete(`/document-attachments/${id}`);
}

export async function fetchDocumentTimeline(
    documentType: DocumentType,
    documentId: string,
): Promise<DocumentTimelineItem[]> {
    const response = await api.get<{ timeline: DocumentTimelineItem[] }>(
        `/documents/${documentType}/${documentId}/timeline`,
    );
    return response.data.timeline;
}

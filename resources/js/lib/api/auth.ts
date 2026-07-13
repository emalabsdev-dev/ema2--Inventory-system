import api from '@/lib/axios';
import axios from 'axios';
import type { User } from '@/types';

interface AuthUserResponse {
    user: User;
}

interface LoginResponse extends AuthUserResponse {
    message: string;
}

interface ProfileUpdateResponse extends AuthUserResponse {
    message: string;
}

export async function login(email: string, password: string): Promise<LoginResponse> {
    await axios.get('/sanctum/csrf-cookie', { withCredentials: true, withXSRFToken: true });
    const response = await api.post<LoginResponse>('/login', { email, password });
    return response.data;
}

export async function logout(): Promise<void> {
    await api.post('/logout');
}

export async function fetchMe(): Promise<User> {
    const response = await api.get<AuthUserResponse>('/me');
    return response.data.user;
}

export async function updateProfile(data: {
    name: string;
    email: string;
}): Promise<ProfileUpdateResponse> {
    const response = await api.put<ProfileUpdateResponse>('/profile', data);
    return response.data;
}

export async function forgotPassword(email: string): Promise<{ message: string }> {
    const response = await api.post<{ message: string }>('/forgot-password', { email });
    return response.data;
}

export async function resetPassword(data: {
    token: string;
    email: string;
    password: string;
    password_confirmation: string;
}): Promise<void> {
    await api.post('/reset-password', data);
}

import axios from 'axios';
import type { AxiosInstance, AxiosRequestConfig, InternalAxiosRequestConfig, AxiosResponse, AxiosError } from 'axios';
import axiosRetry from 'axios-retry';

// Environment variables
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1';

// Storage keys - match config
const AUTH_TOKEN_KEY = 'access_token';

// Create axios instance
const apiClient: AxiosInstance = axios.create({
  baseURL: API_BASE_URL,
  timeout: 10000, // 10 seconds
  headers: {
    'Content-Type': 'application/json',
  },
});

// Request interceptor for authentication
apiClient.interceptors.request.use(
  (config: InternalAxiosRequestConfig): InternalAxiosRequestConfig => {
    const token = localStorage.getItem(AUTH_TOKEN_KEY) || sessionStorage.getItem(AUTH_TOKEN_KEY);
    if (token && config.headers) {
      config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
  },
  (error: AxiosError) => {
    return Promise.reject(error);
  }
);

// Response interceptor for error handling and logging
apiClient.interceptors.response.use(
  (response: AxiosResponse) => {
    // Standardize response format - extract data from success responses
    if (response.data && response.data.success === true) {
      response.data = response.data.data || response.data;
    }
    return response;
  },
  async (error: AxiosError) => {
    // Handle 401 Unauthorized - SIMPLIFIED: just redirect to login
    if (error.response?.status === 401) {
      const currentPath = window.location.pathname;

      // Don't redirect if already on login page
      if (currentPath !== '/login') {
        console.log('401 Unauthorized - redirecting to login');

        // Clear tokens
        localStorage.removeItem(AUTH_TOKEN_KEY);
        sessionStorage.removeItem(AUTH_TOKEN_KEY);

        // Only redirect if not on login page
        window.location.href = '/login';
      }

      return Promise.reject(error);
    }

    // Global error handling
    if (error.response) {
      // Server responded with error status
      const responseData = error.response.data as any;
      console.error('API Error Response:', {
        status: error.response.status,
        statusText: error.response.statusText,
        data: responseData,
        url: error.config?.url,
      });
      let message = 'An error occurred';
      let errors = {};

      if (responseData && responseData.success === false) {
        message = responseData.message || message;
        errors = responseData.errors || {};
      } else if (responseData && responseData.message) {
        message = responseData.message;
      }

      // Assuming toast notification; replace with actual toast library
      if (typeof window !== 'undefined') {
        // Example: toast.error(message);
        console.error('API Error:', message, errors);
      }

      // Attach standardized error to the error object
      (error as any).apiError = { message, errors };
    } else if (error.request) {
      // Network error
      const message = 'Network error. Please check your connection.';
      if (typeof window !== 'undefined') {
        // toast.error(message);
        console.error('Network Error:', message);
      }
      (error as any).apiError = { message, errors: {} };
    } else {
      // Other error
      const message = error.message || 'An unexpected error occurred.';
      if (typeof window !== 'undefined') {
        // toast.error(message);
        console.error('Unexpected Error:', message);
      }
      (error as any).apiError = { message, errors: {} };
    }

    return Promise.reject(error);
  }
);

// Configure retry logic with custom conditions
axiosRetry(apiClient, {
  retries: 3,
  retryDelay: (retryCount) => {
    return retryCount * 1000; // Exponential backoff: 1s, 2s, 3s
  },
  retryCondition: (error) => {
    // Don't retry on auth endpoints to avoid lockouts
    const url = error.config?.url || '';
    const isAuthEndpoint = url.includes('/login') || url.includes('/register') || url.includes('/validate-token') || url.includes('/refresh-token');

    if (isAuthEndpoint) {
      // Only retry auth on network errors, not on 4xx/5xx to prevent brute force
      return axiosRetry.isNetworkError(error) && !error.response;
    }

    // Don't retry on 401 since we handle token refresh manually
    if (error.response?.status === 401) {
      return false;
    }

    // For other endpoints, retry on network errors or 5xx status codes
    return axiosRetry.isNetworkOrIdempotentRequestError(error) || (error.response?.status ?? 0) >= 500;
  },
});

// Named export for setting authorization token
export function setToken(token: string): void {
  localStorage.setItem(AUTH_TOKEN_KEY, token);
}

// Named exports for HTTP methods
export const get = <T = any>(url: string, config?: AxiosRequestConfig): Promise<AxiosResponse<T>> => {
  return apiClient.get(url, config);
};

export const post = <T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<AxiosResponse<T>> => {
  return apiClient.post(url, data, config);
};

export const put = <T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<AxiosResponse<T>> => {
  return apiClient.put(url, data, config);
};

export const del = <T = any>(url: string, config?: AxiosRequestConfig): Promise<AxiosResponse<T>> => {
  return apiClient.delete(url, config);
};

// Named export for the api client
export const api = apiClient;

// Default export
export default apiClient;

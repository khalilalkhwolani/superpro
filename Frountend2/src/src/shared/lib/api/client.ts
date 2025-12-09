import axios, { AxiosInstance, AxiosRequestConfig, AxiosResponse, AxiosError } from 'axios';

// ============================================
// TYPES
// ============================================
interface ApiError {
  message: string;
  errors?: Record<string, string[]>;
  status?: number;
}

// ============================================
// API CLIENT CONFIGURATION
// ============================================
const apiConfig: AxiosRequestConfig = {
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api',
  timeout: 30000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
  withCredentials: true, // For CSRF protection
};

// Create Axios instance
const apiClient: AxiosInstance = axios.create(apiConfig);

// ============================================
// TOKEN MANAGEMENT
// ============================================
const getToken = (): string | null => {
  return localStorage.getItem('access_token');
};

const setToken = (token: string): void => {
  localStorage.setItem('access_token', token);
};

const removeToken = (): void => {
  localStorage.removeItem('access_token');
  localStorage.removeItem('refresh_token');
};

// ============================================
// REQUEST INTERCEPTOR
// ============================================
apiClient.interceptors.request.use(
  (config) => {
    // Add Authorization token
    const token = getToken();
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }

    // Add tenant/branch context (for multi-tenancy support)
    const branchId = localStorage.getItem('current_branch_id');
    if (branchId) {
      config.headers['X-Branch-ID'] = branchId;
    }

    // Add locale
    const locale = localStorage.getItem('locale') || 'ar';
    config.headers['Accept-Language'] = locale;

    // Log request in development
    if (import.meta.env.DEV) {
      console.log('🚀 API Request:', {
        method: config.method?.toUpperCase(),
        url: config.url,
        data: config.data,
      });
    }

    return config;
  },
  (error) => {
    console.error('❌ Request Error:', error);
    return Promise.reject(error);
  }
);

// ============================================
// RESPONSE INTERCEPTOR
// ============================================
apiClient.interceptors.response.use(
  (response: AxiosResponse) => {
    // Log response in development
    if (import.meta.env.DEV) {
      console.log('✅ API Response:', {
        url: response.config.url,
        status: response.status,
        data: response.data,
      });
    }

    // Extract data from Laravel response structure
    // Laravel DDD usually returns: { data: {...}, message: "...", status: 200 }
    return response.data.data !== undefined ? response.data : response;
  },
  async (error: AxiosError<ApiError>) => {
    const originalRequest = error.config as AxiosRequestConfig & { _retry?: boolean };

    // Log error in development
    if (import.meta.env.DEV) {
      console.error('❌ API Error:', {
        url: originalRequest?.url,
        status: error.response?.status,
        message: error.response?.data?.message,
      });
    }

    // Handle 401 Unauthorized - Refresh token
    if (error.response?.status === 401 && !originalRequest?._retry) {
      originalRequest._retry = true;

      try {
        const refreshToken = localStorage.getItem('refresh_token');
        
        if (!refreshToken) {
          throw new Error('No refresh token available');
        }

        const response = await axios.post(`${apiConfig.baseURL}/auth/refresh`, {
          refresh_token: refreshToken,
        });

        const newToken = response.data.access_token;
        setToken(newToken);

        // Retry original request with new token
        if (originalRequest.headers) {
          originalRequest.headers.Authorization = `Bearer ${newToken}`;
        }
        return apiClient(originalRequest);
      } catch (refreshError) {
        // Refresh failed - logout user
        removeToken();
        window.location.href = '/login';
        return Promise.reject(refreshError);
      }
    }

    // Handle 403 Forbidden
    if (error.response?.status === 403) {
      // User doesn't have permission
      console.error('Access Denied: Insufficient permissions');
    }

    // Handle 422 Validation Errors
    if (error.response?.status === 422) {
      console.error('Validation Errors:', error.response.data.errors);
    }

    // Handle 500 Server Error
    if (error.response?.status === 500) {
      console.error('Server Error: Something went wrong on the server');
    }

    return Promise.reject(error);
  }
);

// ============================================
// API CLIENT METHODS
// ============================================
export const api = {
  // GET request
  get: <T = any>(url: string, config?: AxiosRequestConfig) =>
    apiClient.get<T>(url, config),

  // POST request
  post: <T = any>(url: string, data?: any, config?: AxiosRequestConfig) =>
    apiClient.post<T>(url, data, config),

  // PUT request
  put: <T = any>(url: string, data?: any, config?: AxiosRequestConfig) =>
    apiClient.put<T>(url, data, config),

  // PATCH request
  patch: <T = any>(url: string, data?: any, config?: AxiosRequestConfig) =>
    apiClient.patch<T>(url, data, config),

  // DELETE request
  delete: <T = any>(url: string, config?: AxiosRequestConfig) =>
    apiClient.delete<T>(url, config),
};

// ============================================
// EXPORTS
// ============================================
export { getToken, setToken, removeToken };
export default apiClient;

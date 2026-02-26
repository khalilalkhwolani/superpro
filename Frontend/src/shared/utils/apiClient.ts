import axios from 'axios';

export const apiClient = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Add authentication token to all requests
apiClient.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('auth_token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Handle response errors - SIMPLIFIED (no auto-refresh loop)
apiClient.interceptors.response.use(
    (response) => response,
    (error) => {
        // Just log the error, don't try to refresh
        console.error('API Error:', error.response?.status, error.response?.data);

        // Don't redirect on 401 - let the component handle it
        // if (error.response?.status === 401) {
        //   window.location.href = '/login';
        // }

        return Promise.reject(error);
    }
);

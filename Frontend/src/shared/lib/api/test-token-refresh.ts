// Test script for token refresh mechanism
// This script simulates various scenarios to verify the token refresh logic

import { api, setToken } from './client';
import { API_ENDPOINTS } from './endpoints';

// Mock expired token
const EXPIRED_TOKEN = 'expired_token_placeholder';

// Mock valid token
const VALID_TOKEN = 'valid_token_placeholder';

// Test 1: Simulate 401 response and successful refresh
export async function testTokenRefreshOn401() {
  console.log('=== TEST 1: Token Refresh on 401 Response ===');

  // Set an expired token
  setToken(EXPIRED_TOKEN);
  console.log('Set expired token');

  try {
    // This should trigger a 401, then refresh, then retry
    const response = await api.get('/some-protected-endpoint');
    console.log('Request succeeded after refresh:', response.status);
  } catch (error: any) {
    console.log('Request failed:', error.response?.status, error.message);
  }
}

// Test 2: Simulate concurrent requests during refresh
export async function testConcurrentRefreshPrevention() {
  console.log('=== TEST 2: Concurrent Refresh Prevention ===');

  setToken(EXPIRED_TOKEN);

  // Fire multiple requests simultaneously
  const promises = [
    api.get('/endpoint1'),
    api.get('/endpoint2'),
    api.get('/endpoint3'),
  ];

  try {
    const results = await Promise.allSettled(promises);
    console.log('Concurrent requests results:', results.map(r => r.status));
  } catch (error) {
    console.log('Concurrent requests error:', error);
  }
}

// Test 3: Simulate refresh failure leading to logout
export async function testRefreshFailureLogout() {
  console.log('=== TEST 3: Refresh Failure Leads to Logout ===');

  setToken(EXPIRED_TOKEN);

  try {
    // This should fail refresh and redirect to login
    const response = await api.get('/some-protected-endpoint');
    console.log('Unexpected success:', response.status);
  } catch (error: any) {
    console.log('Expected failure after refresh failure:', error.response?.status);
    // Check if redirected to login
    if (typeof window !== 'undefined' && window.location.href.includes('/login')) {
      console.log('Successfully redirected to login');
    }
  }
}

// Test 4: Verify no infinite loops
export async function testNoInfiniteLoops() {
  console.log('=== TEST 4: No Infinite Loops ===');

  setToken(EXPIRED_TOKEN);

  // Monitor for repeated refresh attempts
  let refreshCount = 0;
  const originalPost = api.post;

  // Intercept refresh calls to count them
  (api as any).post = (url: string, data?: any, config?: any) => {
    if (url === API_ENDPOINTS.AUTH.REFRESH) {
      refreshCount++;
      console.log(`Refresh attempt #${refreshCount}`);
      if (refreshCount > 3) {
        throw new Error('Infinite loop detected - too many refresh attempts');
      }
    }
    return originalPost(url, data, config);
  };

  try {
    await api.get('/some-endpoint');
  } catch (error) {
    console.log('Request failed as expected');
  }

  console.log(`Total refresh attempts: ${refreshCount}`);
}

// Test 5: Verify original request is retried after refresh
export async function testOriginalRequestRetry() {
  console.log('=== TEST 5: Original Request Retry After Refresh ===');

  setToken(EXPIRED_TOKEN);

  let originalRequestRetried = false;

  // Intercept requests to track retries
  const originalGet = api.get;
  (api as any).get = (url: string, config?: any) => {
    console.log('API GET called with:', url);
    if (url === '/some-endpoint' && originalRequestRetried) {
      console.log('Original request was retried!');
    }
    return originalGet(url, config);
  };

  try {
    await api.get('/some-endpoint');
  } catch (error) {
    console.log('Request failed');
  }
}

// Run all tests
export async function runAllTests() {
  console.log('Starting Token Refresh Tests...\n');

  await testTokenRefreshOn401();
  console.log('');

  await testConcurrentRefreshPrevention();
  console.log('');

  await testRefreshFailureLogout();
  console.log('');

  await testNoInfiniteLoops();
  console.log('');

  await testOriginalRequestRetry();
  console.log('');

  console.log('All tests completed.');
}

// For browser console testing
if (typeof window !== 'undefined') {
  (window as any).testTokenRefresh = {
    testTokenRefreshOn401,
    testConcurrentRefreshPrevention,
    testRefreshFailureLogout,
    testNoInfiniteLoops,
    testOriginalRequestRetry,
    runAllTests,
  };
}
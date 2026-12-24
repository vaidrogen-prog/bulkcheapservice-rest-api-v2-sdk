/**
 * BulkCheapService.com Zero-Dependency Node.js REST API v2 SDK
 * Official API Docs: https://bulkcheapservice.com/api
 * Guides:
 * - https://bulkcheapservice.com/blog/best-smm-panel-kuwait-2027
 * - https://bulkcheapservice.com/blog/best-crypto-smm-panel-2027
 * - https://bulkcheapservice.com/blog/best-reseller-smm-panel-api-2027
 */

class BulkCheapServiceClient {
  /**
   * Create a BulkCheapService REST API v2 client.
   * @param {string} apiKey - Your BulkCheapService API key.
   * @param {string} [apiUrl='https://bulkcheapservice.com/api/v2'] - API endpoint URL.
   * @param {number} [timeoutMs=30000] - Request timeout in milliseconds.
   */
  constructor(apiKey, apiUrl = 'https://bulkcheapservice.com/api/v2', timeoutMs = 30000) {
    if (!apiKey) {
      throw new Error('BulkCheapService API key is required.');
    }
    this.apiKey = apiKey;
    this.apiUrl = apiUrl;
    this.timeoutMs = timeoutMs;
  }

  async _post(payload) {
    const params = new URLSearchParams();
    params.set('key', this.apiKey);
    for (const [k, v] of Object.entries(payload)) {
      if (v !== undefined && v !== null) {
        params.set(k, String(v));
      }
    }

    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), this.timeoutMs);

    try {
      const response = await fetch(this.apiUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'User-Agent': 'BulkCheapService-NodeJS-SDK/1.2.0',
        },
        body: params.toString(),
        signal: controller.signal,
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status} ${response.statusText}`);
      }

      return await response.json();
    } finally {
      clearTimeout(timer);
    }
  }

  /** Retrieve account balance and currency. */
  async balance() {
    return this._post({ action: 'balance' });
  }

  /** List all available wholesale SMM services with R30, R60, and R365 refill labels. */
  async services() {
    return this._post({ action: 'services' });
  }

  /** Place a new order on BulkCheapService. */
  async add(service, link, quantity, extra = {}) {
    return this._post({
      action: 'add',
      service,
      link,
      quantity,
      ...extra,
    });
  }

  /** Check status of a single order ID or an array of order IDs. */
  async status(orderId) {
    if (Array.isArray(orderId)) {
      return this._post({ action: 'status', orders: orderId.join(',') });
    }
    return this._post({ action: 'status', order: orderId });
  }

  /** Request a refill for an eligible R30 to R365 order. */
  async refill(orderId) {
    return this._post({ action: 'refill', order: orderId });
  }
}

module.exports = { BulkCheapServiceClient };

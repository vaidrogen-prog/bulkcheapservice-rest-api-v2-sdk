"""
BulkCheapService.com Zero-Dependency Python REST API v2 SDK
Official API Docs: https://bulkcheapservice.com/api
Guides:
- https://bulkcheapservice.com/blog/best-crypto-smm-panel-2027
- https://bulkcheapservice.com/blog/best-reseller-smm-panel-api-2027
"""

import json
import urllib.parse
import urllib.request


class BulkCheapServiceClient:
    """Zero-dependency client for BulkCheapService Perfect Panel REST API v2."""

    def __init__(self, api_key, api_url="https://bulkcheapservice.com/api/v2", timeout=30):
        self.api_key = api_key
        self.api_url = api_url
        self.timeout = timeout

    def _post(self, payload):
        data = dict(payload)
        data["key"] = self.api_key
        encoded = urllib.parse.urlencode(data).encode("utf-8")
        req = urllib.request.Request(
            self.api_url,
            data=encoded,
            headers={
                "Content-Type": "application/x-www-form-urlencoded",
                "User-Agent": "BulkCheapService-Python-SDK/1.0",
            },
            method="POST",
        )
        with urllib.request.urlopen(req, timeout=self.timeout) as resp:
            return json.loads(resp.read().decode("utf-8"))

    def balance(self):
        """Retrieve account balance and currency."""
        return self._post({"action": "balance"})

    def services(self):
        """List all available wholesale SMM services with R30/R60/R365 refill details."""
        return self._post({"action": "services"})

    def add_order(self, service, link, quantity, **extra):
        """Place a new order on BulkCheapService."""
        payload = {
            "action": "add",
            "service": service,
            "link": link,
            "quantity": quantity,
        }
        payload.update(extra)
        return self._post(payload)

    def status(self, order_id):
        """Check status of a single order ID."""
        return self._post({"action": "status", "order": order_id})

    def multi_status(self, order_ids):
        """Check status of multiple order IDs in one batch call."""
        orders_param = ",".join(str(oid) for oid in order_ids)
        return self._post({"action": "status", "orders": orders_param})

    def refill(self, order_id):
        """Request a refill for an eligible R30/R60/R365 order."""
        return self._post({"action": "refill", "order": order_id})

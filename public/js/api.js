// API Helper Functions
class API {
  static baseURL = "./";

  static async request(endpoint, options = {}) {
    const url = `${this.baseURL}api.php?action=${endpoint}`;
    const defaultOptions = {
      headers: {
        "Content-Type": "application/json",
      },
    };

    try {
      const response = await fetch(url, { ...defaultOptions, ...options });

      if (response.status === 401) {
        localStorage.removeItem("user");
        window.location.href = "/views/login.html";
        return null;
      }

      return await response.json();
    } catch (error) {
      console.error("API Error:", error);
      return { success: false, message: error.message };
    }
  }

  static async get(endpoint) {
    return this.request(endpoint, { method: "GET" });
  }

  static async post(endpoint, data) {
    return this.request(endpoint, {
      method: "POST",
      body: JSON.stringify(data),
    });
  }

  static async put(endpoint, data) {
    return this.request(endpoint, {
      method: "PUT",
      body: JSON.stringify(data),
    });
  }

  static async delete(endpoint) {
    return this.request(endpoint, { method: "DELETE" });
  }
}

// Storage Helper
class Storage {
  static setUser(user) {
    localStorage.setItem("user", JSON.stringify(user));
  }

  static getUser() {
    return JSON.parse(localStorage.getItem("user") || "{}");
  }

  static removeUser() {
    localStorage.removeItem("user");
  }

  static setSalesCache(sales) {
    localStorage.setItem("offline_sales", JSON.stringify(sales));
  }

  static getSalesCache() {
    return JSON.parse(localStorage.getItem("offline_sales") || "[]");
  }

  static clearSalesCache() {
    localStorage.removeItem("offline_sales");
  }
}

// Notification Helper
class Notify {
  static success(message, duration = 3000) {
    this.show(message, "success", duration);
  }

  static error(message, duration = 3000) {
    this.show(message, "error", duration);
  }

  static info(message, duration = 3000) {
    this.show(message, "info", duration);
  }

  static show(message, type = "info", duration = 3000) {
    const notification = document.createElement("div");
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-semibold z-50 ${
      type === "success"
        ? "bg-green-600"
        : type === "error"
        ? "bg-red-600"
        : "bg-blue-600"
    }`;
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
      notification.remove();
    }, duration);
  }
}

// Offline Mode Helper
class OfflineMode {
  static isOnline() {
    return navigator.onLine;
  }

  static addSaleToQueue(sale) {
    const queue = Storage.getSalesCache();
    queue.push({
      ...sale,
      timestamp: new Date().toISOString(),
      synced: false,
    });
    Storage.setSalesCache(queue);
    Notify.info("Sale saved for sync");
  }

  static async syncOfflineSales() {
    if (!this.isOnline()) {
      Notify.error("Not connected to internet");
      return false;
    }

    const queue = Storage.getSalesCache();
    if (queue.length === 0) return true;

    for (const sale of queue) {
      try {
        const response = await API.post("sales/add", {
          product_id: sale.product_id,
          quantity: sale.quantity,
          total_amount: sale.total_amount,
          payment_method: sale.payment_method,
        });

        if (!response.success) {
          Notify.error("Failed to sync: " + response.message);
          return false;
        }
      } catch (error) {
        Notify.error("Sync error: " + error.message);
        return false;
      }
    }

    Storage.clearSalesCache();
    Notify.success("All offline sales synced!");
    return true;
  }
}

// Date Utility
class DateUtil {
  static format(date, format = "YYYY-MM-DD") {
    const d = new Date(date);
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    const hours = String(d.getHours()).padStart(2, "0");
    const minutes = String(d.getMinutes()).padStart(2, "0");

    return format
      .replace("YYYY", year)
      .replace("MM", month)
      .replace("DD", day)
      .replace("HH", hours)
      .replace("mm", minutes);
  }

  static isToday(date) {
    const today = new Date();
    const checkDate = new Date(date);
    return today.toDateString() === checkDate.toDateString();
  }

  static isExpiringSoon(expiryDate, days = 30) {
    const expiry = new Date(expiryDate);
    const today = new Date();
    const daysUntilExpiry = Math.ceil((expiry - today) / (1000 * 60 * 60 * 24));
    return daysUntilExpiry <= days && daysUntilExpiry > 0;
  }
}

// Export for CSV
class Export {
  static toCSV(data, filename = "export.csv") {
    if (!data || data.length === 0) {
      alert("No data to export");
      return;
    }

    const headers = Object.keys(data[0]);
    let csv = headers.join(",") + "\n";

    data.forEach((row) => {
      csv +=
        headers
          .map((header) => {
            const value = row[header];
            if (typeof value === "string" && value.includes(",")) {
              return `"${value}"`;
            }
            return value;
          })
          .join(",") + "\n";
    });

    this.download(csv, filename, "text/csv");
  }

  static download(content, filename, type = "text/plain") {
    const blob = new Blob([content], { type });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  }
}

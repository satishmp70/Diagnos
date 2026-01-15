import { defineStore } from 'pinia';
import axios from 'axios';

export const useAppStore = defineStore('app', {
  state: () => ({
    isBooted: false,
    context: null, // 'central' or 'tenant'
    appData: null, // Additional data (app_name, tenant_id, etc)
    user: null,
    token: null,
  }),
  actions: {
    async boot() {
      // Determine the boot endpoint based on implicit domain
      // In production, backend is same domain. In dev, we might need configuration.
      // Assuming proxy is set up or CORS allowed.

      const baseURL = 'http://localhost:8000'; // Hardcoded for this phase
      axios.defaults.baseURL = baseURL; // Simple global config for now

      try {
        let response;
        // Try central/tenant specific boot logic if endpoints differ via subdomains on backend
        // But our backend design has:
        // Central: GET /boot
        // Tenant: GET /api/boot (under tenancy middleware)

        // Since the browser URL dictates where the request goes, 
        // if we are at localhost:8000 (Central), /boot works.
        // If we are at foo.localhost:8000 (Tenant), /api/boot works.
        // We need to try both or unify them? 
        // Actually, standardized architecture suggests a single /boot endpoint that behaves differently contextually,
        // but our implementation plan put them at /boot and /api/boot. 
        // Let's try /api/boot first (Tenant), if 404/error, try /boot (Central).
        // OR better: Just rely on consistent API gateway or relative path.

        // Let's assume standard Laravel API prefix for tenant is /api.
        try {
          response = await axios.get('/api/boot');
        } catch (e) {
          // If /api/boot fails (e.g. we are on central which doesn't have it, or public central route)
          // Try root /boot which is actually /api/boot in our route definition
          // Wait, central route is defined in api.php, so it IS /api/boot.
          // So both are /api/boot.
          console.log('Boot retrying...');
          throw e;
        }

        const data = response.data;
        this.context = data.type;
        this.appData = data;
        this.isBooted = true;

        // Load token from storage if exists
        const token = localStorage.getItem('token');
        if (token) {
          this.token = token;
          axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
          // Optionally fetch user profile here
        }

        return getRouteForContext(data.type);

      } catch (error) {
        console.error('Boot failed', error);
        throw error;
      }
    },

    setToken(token, user) {
      this.token = token;
      this.user = user;
      localStorage.setItem('token', token);
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    },

    logout() {
      this.token = null;
      this.user = null;
      localStorage.removeItem('token');
    }
  },
});

function getRouteForContext(type) {
  if (type === 'central') return '/super/login';
  if (type === 'tenant') return '/login';
  return '/';
}

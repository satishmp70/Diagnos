<template>
  <div class="dashboard">
    <header>
      <h1>{{ tenantName }} Dashboard</h1>
      <button @click="logout">Logout</button>
    </header>
    <main>
      <div class="grid">
        <div class="card">
          <h3>Tests</h3>
          <p>Manage diagnostic tests.</p>
        </div>
        <div class="card">
          <h3>Users</h3>
          <p>Manage staff and patients.</p>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { useRouter } from 'vue-router';
import { computed } from 'vue';

const store = useAppStore();
const router = useRouter();

const tenantName = computed(() => store.appData?.tenant_id || 'Tenant');

const logout = () => {
    store.logout();
    router.push('/login');
};
</script>

<style scoped>
.dashboard { padding: 20px; }
header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #10b981; padding-bottom: 10px; }
main { margin-top: 20px; }
.grid { display: flex; gap: 20px; }
.card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; width: 200px; text-align: center; }
</style>

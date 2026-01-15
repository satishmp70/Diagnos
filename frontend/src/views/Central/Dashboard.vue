<template>
  <div class="dashboard">
    <header>
      <h1>Super Admin Dashboard</h1>
      <button @click="logout">Logout</button>
    </header>
    <main>
      <div class="card">
        <h3>Tenants</h3>
        <p>Manage your ecosystem.</p>
        <button>Create Tenant</button>
      </div>
    </main>
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { useRouter } from 'vue-router';

const store = useAppStore();
const router = useRouter();

const logout = () => {
    store.logout();
    router.push('/super/login');
};
</script>

<style scoped>
.dashboard { padding: 20px; }
header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
main { margin-top: 20px; }
.card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; max-width: 300px; }
</style>

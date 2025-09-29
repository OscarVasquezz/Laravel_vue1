<template>
  <div>
    <!-- Formulario de login -->
    <div v-if="!showDashboard">
      <h1>Login</h1>
      <form @submit.prevent="login">
        <input v-model="email" type="email" placeholder="Email" required />
        <input v-model="password" type="password" placeholder="Password" required />
        
        <select v-model="tenant" required>
          <option value="empresa1">Empresa1</option>
          <option value="empresa2">Empresa2</option>
        </select>
        
        <button type="submit">Ingresar</button>
      </form>
      <p v-if="error" style="color:red">{{ error }}</p>
    </div>

    <!-- Dashboard -->
    <div v-else>
      <Dashboard :tenant="tenant" :token="token" @logout="logout"/>
    </div>
  </div>
</template>

<script>
import api from '../api/axios';
import Dashboard from './Dashboard.vue';

export default {
  components: { Dashboard },
  data() {
    return {
      email: '',
      password: '',
      tenant: 'empresa1',
      error: '',
      token: '',
      showDashboard: false,
    };
  },
  methods: {
    // ⚡ Login
    async login() {
      try {
        const res = await api.post(`/${this.tenant}/login`, {
          email: this.email,
          password: this.password,
        });

        // Guardar token correctamente
        this.token = res.data.access_token;
        this.showDashboard = true;
        this.error = '';
      } catch (err) {
        this.error = err.response?.data?.message || 'Error al autenticar';
      }
    },

    // Logout: limpia token y vuelve al login
    logout() {
      this.token = '';
      this.showDashboard = false;
      this.email = '';
      this.password = '';
      this.error = '';
    },
  },
};
</script>

<style scoped>
input, select {
  display: block;
  margin: 5px 0;
  padding: 8px;
}
button {
  padding: 8px 12px;
  margin-top: 10px;
  cursor: pointer;
}
</style>

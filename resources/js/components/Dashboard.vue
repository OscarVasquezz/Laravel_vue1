<template>
  <div>
    <h1>Dashboard - {{ tenant }}</h1>

    <table border="1">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Precio</th>
          <th>Categoria</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="prod in productos" :key="prod.id">
          <td>{{ prod.id }}</td>
          <td>{{ prod.nombre }}</td>
          <td>{{ prod.precio }}</td>
          <td>{{ prod.categoria }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import api from '../api/axios';

export default {
  props: ['tenant', 'token'],
  data() {
    return {
      productos: [],
    };
  },
  async created() {
    try {
      // ⚡ Llamada al endpoint correcto de productos
      const res = await api.get(`/${this.tenant}/productos`, {
        headers: { Authorization: `Bearer ${this.token}` },
      });
      this.productos = res.data;
    } catch (err) {
      console.error('Error al cargar productos:', err.response?.data || err);
    }
  },
};
</script>

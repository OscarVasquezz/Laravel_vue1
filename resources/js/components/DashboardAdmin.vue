<template>
  <div>
    <h1>Admin Dashboard - {{ tenant }}</h1>

    <h2>Productos</h2>
    <ProductoForm :tenant="tenant" :token="token" @saved="loadProductos" />
    <ul>
      <li v-for="p in productos" :key="p.id">{{ p.nombre }} - {{ p.precio }}
        <button @click="editProducto(p)">Editar</button>
        <button @click="deleteProducto(p.id)">Eliminar</button>
      </li>
    </ul>

    <h2>Usuarios</h2>
    <UsuarioForm :tenant="tenant" :token="token" @saved="loadUsuarios" />
    <ul>
      <li v-for="u in usuarios" :key="u.id">{{ u.name }} - {{ u.email }}
        <button @click="editUsuario(u)">Editar</button>
        <button @click="deleteUsuario(u.id)">Eliminar</button>
      </li>
    </ul>
  </div>
</template>

<script>
import ProductoForm from './ProductoForm.vue';
import UsuarioForm from './UsuarioForm.vue';
import api from '../api/axios';

export default {
  props: ['tenant', 'token'],
  components: { ProductoForm, UsuarioForm },
  data() {
    return {
      productos: [],
      usuarios: [],
      editProductoData: null,
      editUsuarioData: null,
    };
  },
  created() {
    this.loadProductos();
    this.loadUsuarios();
  },
  methods: {
    async loadProductos() {
      const res = await api.get(`/${this.tenant}/productos`, { headers: { Authorization: `Bearer ${this.token}` } });
      this.productos = res.data;
    },
    async loadUsuarios() {
      const res = await api.get(`/${this.tenant}/usuarios`, { headers: { Authorization: `Bearer ${this.token}` } });
      this.usuarios = res.data;
    },
    editProducto(p) { this.editProductoData = p; },
    editUsuario(u) { this.editUsuarioData = u; },
    async deleteProducto(id) {
      await api.delete(`/${this.tenant}/productos/${id}`, { headers: { Authorization: `Bearer ${this.token}` } });
      this.loadProductos();
    },
    async deleteUsuario(id) {
      await api.delete(`/${this.tenant}/usuarios/${id}`, { headers: { Authorization: `Bearer ${this.token}` } });
      this.loadUsuarios();
    },
  },
};
</script>

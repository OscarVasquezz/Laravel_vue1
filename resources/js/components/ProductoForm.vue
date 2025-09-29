<template>
  <div>
    <h2>{{ editMode ? 'Editar' : 'Nuevo' }} Producto</h2>
    <form @submit.prevent="submit">
      <input v-model="form.nombre" placeholder="Nombre" />
      <input v-model.number="form.precio" placeholder="Precio" type="number" />
      <input v-model="form.categoria" placeholder="Categoria" />
      <button type="submit">{{ editMode ? 'Actualizar' : 'Crear' }}</button>
    </form>
  </div>
</template>

<script>
import api from '../api/axios';

export default {
  props: ['tenant', 'token', 'producto'],
  data() {
    return {
      form: { nombre: '', precio: 0, categoria: '' },
      editMode: false,
    };
  },
  created() {
    if (this.producto) {
      this.form = { ...this.producto };
      this.editMode = true;
    }
  },
  methods: {
    async submit() {
      try {
        if (this.editMode) {
          await api.put(`/${this.tenant}/productos/${this.form.id}`, this.form, {
            headers: { Authorization: `Bearer ${this.token}` },
          });
        } else {
          await api.post(`/${this.tenant}/productos`, this.form, {
            headers: { Authorization: `Bearer ${this.token}` },
          });
        }
        alert('Producto guardado');
        this.$emit('saved');
      } catch (err) {
        console.error(err);
      }
    },
  },
};
</script>

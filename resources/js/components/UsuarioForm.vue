<template>
  <div>
    <h2>{{ editMode ? 'Editar' : 'Nuevo' }} Usuario</h2>
    <form @submit.prevent="submit">
      <input v-model="form.name" placeholder="Nombre" />
      <input v-model="form.email" placeholder="Email" />
      <input v-model="form.password" placeholder="Password" type="password" />
      <button type="submit">{{ editMode ? 'Actualizar' : 'Crear' }}</button>
    </form>
  </div>
</template>

<script>
import api from '../api/axios';

export default {
  props: ['tenant', 'token', 'usuario'],
  data() {
    return {
      form: { name: '', email: '', password: '' },
      editMode: false,
    };
  },
  created() {
    if (this.usuario) {
      this.form = { ...this.usuario, password: '' };
      this.editMode = true;
    }
  },
  methods: {
    async submit() {
      try {
        if (this.editMode) {
          await api.put(`/${this.tenant}/usuarios/${this.form.id}`, this.form, {
            headers: { Authorization: `Bearer ${this.token}` },
          });
        } else {
          await api.post(`/${this.tenant}/usuarios`, this.form, {
            headers: { Authorization: `Bearer ${this.token}` },
          });
        }
        alert('Usuario guardado');
        this.$emit('saved');
      } catch (err) {
        console.error(err);
      }
    },
  },
};
</script>

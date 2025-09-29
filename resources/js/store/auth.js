export const authModule = {
  state: () => ({
    token: localStorage.getItem('token') || null,
    user: null
  }),
  mutations: {
    setToken(state, token){
      state.token = token;
      localStorage.setItem('token', token);
    },
    setUser(state, user){
      state.user = user;
    },
    logout(state){
      state.token = null;
      state.user = null;
      localStorage.removeItem('token');
    }
  },
  actions: {
    async fetchUser({ commit }){
      try {
        const response = await api.get('/user');
        commit('setUser', response.data);
      } catch {
        commit('logout');
      }
    }
  }
};

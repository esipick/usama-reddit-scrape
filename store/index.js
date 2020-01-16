import Vue from 'vue'
import Vuex from 'vuex'
import axios from 'axios'
import VueAxios from 'vue-axios'
Vue.use(Vuex)
Vue.use(VueAxios, axios)

const createStore = () => {
  return new Vuex.Store({
    state: {
      posts: [],
      base_url: 'http://redditapi.esipick.com'
    },
    actions: {
      loadPosts: function ({ commit, state }) {
        axios.get(state.base_url + '/posts/getAll')
          .then(r => r.data)
          .then(posts => {
            commit('SET_POSTS', posts)
          })
      }
    },
    mutations: {
      SET_POSTS (state, posts) {
        state.posts = posts
      }
    },
    getters: {
      getBaseUrl: state => () => {
        return state.base_url
      }
    }
  })
}
export default createStore

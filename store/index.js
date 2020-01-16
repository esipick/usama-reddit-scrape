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
      base_url: 'http://redditapi.esipick.com' // Set your url here
    },
    actions: {
      loadPosts: function ({ commit, state }) {
        axios.get(state.base_url + '/posts/getAll')
          .then(r => r.data)
          .then(posts => {
            commit('SET_POSTS', posts)
          })
      },
      deletePost: function ({ commit, state }, payload) {
        axios.delete(state.base_url + '/posts/delete/' + payload.id)
          .then(resp => {
            console.log(resp)
            commit('DELETE_POST', payload)
          }).catch(error => {
            console.log(error)
          })
      }
    },
    mutations: {
      SET_POSTS (state, posts) {
        state.posts = posts
      },
      DELETE_POST (state, post) {
        const index = state.posts.map(item => item.id).indexOf(post.id)
        state.posts.splice(index, 1)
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

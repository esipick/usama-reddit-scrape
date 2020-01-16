<template>
    <v-layout align-center column justify-center>
        <v-flex md12 sm8 xs12>
            <v-data-table
                    :headers="headers"
                    :items="posts"
                    class="elevation-1"
            >
                <template v-slot:items="props">

                    <td >{{ props.item.rid }}</td>
                    <td >{{ props.item.headline }}</td>
                    <td >{{ props.item.content }}</td>
                    <td >{{ props.item.user.username }}</td>
                    <td >{{ props.item.created_at }}</td>
                    <td>
                        <v-btn color="error" @click="$store.dispatch('deletePost', props.item),notification = true">Delete</v-btn>
                    </td>

                </template>
            </v-data-table>


        </v-flex>
            <v-flex>
                <v-container>


                <v-btn color="secondary" @click="$store.dispatch('loadPosts')">Refresh Table</v-btn>
                <v-btn color="primary" href="/">Table</v-btn>
                <v-btn color="error" href="/about">About</v-btn>
                </v-container>

            </v-flex>
        <v-snackbar
                v-model="notification"
                top
                right
        >
             Post deleted successfully.
            <v-btn
                    flat
                    @click="notification =  !notification"
            >
                Close
            </v-btn>
        </v-snackbar>


    </v-layout>
</template>
<script>
  import { mapState } from 'vuex'

  export default {
    data () {
      return {
        id: 1,
        notification: false,
        dialog: true,
        options: {
          color: 'primary',
          width: 290,
          zIndex: 200
        },
        headers: [
          {
            text: 'ID.',
            align: 'left',
            sortable: true,
            value: 'rid'
          },
          { text: 'Headline',
            align: 'left',

            value: 'headline' },
          { text: 'Content',
            value: 'content',
            align: 'left'
          },
          { text: 'User Name', value: 'user.username', align: 'left'
          }, {
            text: 'Created At', value: 'created_at'
          }, {
            text: 'Action'
          }
        ]
      }
    },

    mounted () {
      this.$store.dispatch('loadPosts')
    },
    computed: mapState([
      'posts'
    ])
  }
</script>

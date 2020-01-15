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

                </template>
            </v-data-table>

        </v-flex>
    </v-layout>
</template>
<script>
  import { mapState } from 'vuex'

  export default {
    data () {
      return {
        id: 1,
        headers: [
          {
            text: 'ID.',
            align: 'left',
            sortable: false,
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

<template>
  <div id="example">
   <button class="btn btn-secondary" v-on:click="greet">Greet</button>
  </div>
</template>

<script>
export default {
 name:'componenteEx',
 data(){
  return{
    name: 'Vue.js'
  }},
  methods: {
    greet: function (event) {
      alert('Hello ' + this.name + '!')
      alert(event.target.tagName)
    }
  },
  mounted() {
     console.log('Component Exemplo mounted.')
 }

}
</script>

<style>

</style>
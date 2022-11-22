<template>
    <div>
    </div>
</template>

<script>
import componenteEx from './componenteEx.vue';
import pesquisa from './contas/pesquisa.vue';

export default {
 name: 'App',
 components: {
    pesquisa,
 },

 mounted() {
     console.log('Component mounted.')
 }
}
</script>

<style>

#app {
 /*font-family: "Haas Grot Text R Web", "Helvetica Neue", Helvetica, Arial, sans-serif;
 font-family: 'Poppins', sans-serif;
 -webkit-font-smoothing: antialiased;
 -moz-osx-font-smoothing: grayscale;
 text-align: center;
 color: #2c3e50;
 margin-top: 60px; */

 color: #2c3e50;
 
}

</style>

<template>
 <div class="container">
     <div class="row justify-content-center">
         <div class="col-md-8">
             <div class="card">
                 <div class="card-header">Example Component</div>

                 <div class="card-body">
                     I'm an example component.
                 </div>
             </div>
         </div>
     </div>
 </div>
</template>

<script>
export default {
 name: 'App',
 components: {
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

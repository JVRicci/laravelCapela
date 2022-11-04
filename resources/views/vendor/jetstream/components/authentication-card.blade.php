<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 mt-0 sm:pt-0 bg-gray-100" id='card-jet'>
    <div>
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md  mt-6 px-6 py-4  bg-white shadow-md overflow-hidden sm:rounded-lg">
        {{ $slot }}
    </div>
</div>

<style>
@import url('style/main.css');
#card-jet{
    margin-top: -5%;
    background-color:var(--cor-secundaria--)
}

</style>

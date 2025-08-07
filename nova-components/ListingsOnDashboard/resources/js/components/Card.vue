<template>
  <Card class="flex flex-col items-center justify-center">
    <div class="px-3 py-3">
      <h1 class="text-center text-3xl text-gray-500 font-light">Listings Dashboard Test</h1>
      <p class="text-center text-gray-400 mt-2">Component is working!</p>
      <div class="mt-4 p-4 bg-blue-100 rounded">
        <p class="text-sm">Loading listings...</p>
      </div>
    </div>
  </Card>
</template>

<script>
export default {
  props: [
    'card',
  ],

  mounted() {
    console.log('ListingsOnDashboard component mounted!');
  }
}
</script>

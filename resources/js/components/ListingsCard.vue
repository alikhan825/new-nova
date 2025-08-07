<template>
  <Card class="flex flex-col">
    <div class="px-3 py-3">
      <h1 class="text-center text-3xl text-gray-500 font-light mb-6">Listings Dashboard</h1>
      
      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
        <p class="mt-2 text-gray-500">Loading listings...</p>
      </div>
      
      <div v-else-if="listings.length === 0" class="text-center py-8">
        <p class="text-gray-500">No listings available</p>
      </div>
      
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div 
          v-for="listing in listings" 
          :key="listing.id"
          class="bg-white rounded-lg shadow-md p-4 cursor-pointer hover:shadow-lg transition-shadow"
          @click="viewListing(listing.id)"
        >
          <div class="flex items-start space-x-4">
            <div 
              class="w-16 h-16 bg-contain bg-no-repeat bg-center rounded"
              :style="{ 'background-image': 'url(' + listing.logo_url + ')' }"
            ></div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between mb-2">
                <p v-if="listing.is_featured" class="text-xs text-success flex items-center">
                  <svg class="fill-current text-gray-500 w-3 h-3 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path d="M13,8 L13,0 L3,12 L7,12 L7,20 L17,8 L13,8 Z"></path>
                  </svg>
                  Featured
                </p>
              </div>
              
              <h3 class="text-lg font-bold text-gray-900 mb-1">{{ listing.name }}</h3>
              
              <div class="text-sm text-gray-600 space-y-1">
                <p v-if="listing.hours"><span class="font-semibold">Hours:</span> {{ listing.hours }}</p>
                <p><span class="font-semibold">Address:</span> {{ listing.address }}, {{ listing.city }}, {{ listing.state }} {{ listing.zip }}</p>
                <p><span class="font-semibold">Phone:</span> {{ listing.phone }}</p>
                <p v-if="listing.distance" class="inline-block bg-success rounded px-2 py-1 text-xs font-semibold text-white">{{ listing.distance }} mi.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Card>
</template>

<script>
export default {
  props: [
    'card',
  ],

  data() {
    return {
      loading: true,
      listings: []
    }
  },

  mounted() {
    this.loadListings();
  },

  methods: {
    loadListings() {
      this.loading = true;
      
      // Fetch all listings without any search parameters
      axios.post('/nova-vendor/listing-search/search', {}).then(response => {
        this.listings = response.data.data;
      }).catch(error => {
        console.error('Error loading listings:', error);
      }).finally(() => {
        this.loading = false;
      });
    },

    viewListing(id) {
      // Navigate to the listing detail page
      this.$router.push({ name: 'listing-detail', params: { id: id } });
    }
  }
}
</script> 
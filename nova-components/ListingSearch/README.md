# ListingSearch Nova Tool

A Laravel Nova tool that provides a comprehensive listing search interface within the Nova admin panel.

## Features

- **Search Listings**: Search for listings by location, specialty, and lien type
- **View Listing Details**: Get detailed information about each listing
- **Rate Listings**: Rate listings with a star rating system
- **Favorites**: Add and manage favorite listings
- **Reviews**: Write and view reviews for listings
- **Chat Integration**: Chat with listing owners
- **Client Management**: View and manage client information

## Installation

The tool is already integrated into the main Laravel 12 application. The following components have been created:

### Backend Components

1. **Main Tool Class**: `nova-components/ListingSearch/src/ListingSearch.php`
2. **Service Provider**: `nova-components/ListingSearch/src/ToolServiceProvider.php`
3. **Controller**: `nova-components/ListingSearch/src/Http/Controllers/ListingSearchController.php`
4. **Middleware**: `nova-components/ListingSearch/src/Http/Middleware/Authorize.php`
5. **API Routes**: `nova-components/ListingSearch/routes/api.php`
6. **Navigation View**: `nova-components/ListingSearch/resources/views/navigation.blade.php`

### Frontend Components

1. **JavaScript**: `nova-components/ListingSearch/dist/js/tool.js` (copied from Laravel 7)
2. **CSS Styles**: `nova-components/ListingSearch/dist/css/tool.css`
3. **Package Configuration**: `nova-components/ListingSearch/package.json`
4. **Webpack Configuration**: `nova-components/ListingSearch/webpack.mix.js`

## API Endpoints

The tool provides the following API endpoints:

- `GET /nova-vendor/listing-search/search` - Search listings
- `POST /nova-vendor/listing-search/rate/{listingId}` - Rate a listing
- `POST /nova-vendor/listing-search/favorite/{listingId}` - Add to favorites
- `GET /nova-vendor/listing-search/favorited/{listingId}` - Check if favorited
- `GET /nova-vendor/listing-search/listing/{listingId}` - Get listing details
- `GET /nova-vendor/listing-search/listing/{listingId}/review` - Get review
- `POST /nova-vendor/listing-search/listing/{listingId}/review` - Save review
- `POST /nova-vendor/listing-search/listing/{listingId}/chat-now` - Chat with listing
- `GET /nova-vendor/listing-search/clients` - Get clients

## Permissions

The following permissions are required:

- `view listing search` - Access the listing search tool
- `rate listings` - Rate listings
- `favorite listings` - Add listings to favorites
- `manage clinic listings` - Manage clinic listings
- `view listing metrics` - View listing metrics

## Usage

1. Log into your Laravel Nova admin panel
2. You'll see a "Listing Search" link in the sidebar
3. Click on it to access the listing search interface
4. Use the search form to find listings by location, specialty, or lien type
5. View listing details, rate listings, add to favorites, and more

## Development

To modify the frontend components:

1. Navigate to `nova-components/ListingSearch/`
2. Install dependencies: `npm install`
3. Run development: `npm run dev`
4. Build for production: `npm run production`

## Integration

The tool integrates with the existing Laravel application:

- Uses existing `SearchController` and `ListingController`
- Leverages existing `Listing` and `Client` models
- Works with existing permissions and roles system
- Integrates with Nova's authentication and authorization

## Notes

- The JavaScript file (`tool.js`) was copied from the Laravel 7 version
- The tool uses Vue.js components for the frontend interface
- All API calls are authenticated through Nova's middleware
- The tool respects user permissions and roles 
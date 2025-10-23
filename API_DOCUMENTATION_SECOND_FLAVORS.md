# Second Flavors API Documentation

## Base URL
```
http://127.0.0.1:8000/api
```

---

## 1. Get All Second Flavors
**Endpoint:** `GET /api/second-flavors`

**Description:** Get all active second flavors (public - no authentication required)

**Success Response (200):**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Spicy",
            "image": "http://localhost:8000/storage/second-flavors/spicy.jpg"
        },
        {
            "id": 2,
            "name": "Mild",
            "image": "http://localhost:8000/storage/second-flavors/mild.jpg"
        }
    ]
}
```

---

## 2. Get Single Second Flavor
**Endpoint:** `GET /api/second-flavors/{id}`

**Example:** `GET /api/second-flavors/1`

**Success Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Spicy",
        "image": "http://localhost:8000/storage/second-flavors/spicy.jpg"
    }
}
```

**Error Response (404):**
```json
{
    "success": false,
    "message": "Second flavor not found",
    "error": "No query results for model..."
}
```

---

## 3. Get Menus by Second Flavor ⭐ **IMPORTANT**
**Endpoint:** `POST /api/second-flavors/menus`

**Description:** Get all menus that use a specific second flavor

**Request Body:**
```json
{
    "flavour_id": 1
}
```

**⚠️ IMPORTANT NOTES:**
1. **Parameter name is `flavour_id`** (British spelling with 'u')
2. Must be **POST request**, NOT GET
3. `flavour_id` must exist in `second_flavors` table
4. Only returns menus where:
   - `status = 'active'`
   - `is_available = true`
   - `second_flavor_id` matches the provided ID

**Success Response (200):**
```json
{
    "success": true,
    "message": "Menus retrieved successfully",
    "data": {
        "flavour": {
            "id": 1,
            "name": "Spicy",
            "image_url": "http://localhost:8000/storage/second-flavors/spicy.jpg"
        },
        "menus": [
            {
                "id": 5,
                "name": "Chicken Biryani",
                "description": "Aromatic spicy rice with chicken",
                "price": "12.99",
                "vat_price": "2.60",
                "currency": "GBP",
                "category_id": 1,
                "restaurant_id": 1,
                "spice_level": 3,
                "preparation_time": 25,
                "calories": 450,
                "tags": ["Spicy", "Non-Veg", "Popular"],
                "allergen": "Contains Dairy",
                "dietary_flags": ["Halal", "Non-Vegetarian"],
                "status": "active",
                "is_available": true,
                "created_at": "01, Jan 2025 10:00:00 AM"
            }
        ],
        "total_menus": 1
    }
}
```

**Error Response - Invalid Flavor ID (200):**
```json
{
    "success": false,
    "message": "Please provide valid flavour ID"
}
```

**Error Response - Flavor Not Found (200):**
```json
{
    "success": false,
    "message": "Flavour not found"
}
```

**Error Response - Server Error (500):**
```json
{
    "success": false,
    "message": "Failed to fetch menus",
    "error": "Error details..."
}
```

---

## Testing Examples

### Using Postman:
1. **Method:** POST
2. **URL:** `http://127.0.0.1:8000/api/second-flavors/menus`
3. **Headers:**
   - Content-Type: application/json
4. **Body (raw JSON):**
```json
{
    "flavour_id": 1
}
```

### Using cURL:
```bash
curl -X POST http://127.0.0.1:8000/api/second-flavors/menus \
  -H "Content-Type: application/json" \
  -d '{"flavour_id": 1}'
```

### Using JavaScript/Fetch:
```javascript
fetch('http://127.0.0.1:8000/api/second-flavors/menus', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    },
    body: JSON.stringify({
        flavour_id: 1
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

---

## Common Issues & Solutions

### Issue 1: Empty menus array
**Reason:** No menus have `second_flavor_id = {your_id}` in database

**Solution:** 
- Make sure menus have `second_flavor_id` set when creating/updating
- Check if menus are `active` and `is_available = true`

### Issue 2: "Please provide valid flavour ID"
**Reason:** 
- Parameter name wrong (using `flavor_id` instead of `flavour_id`)
- OR flavor ID doesn't exist in database

**Solution:**
- Use `flavour_id` with 'u' (British spelling)
- Verify flavor exists: `GET /api/second-flavors`

### Issue 3: No data showing
**Reasons:**
1. Wrong parameter name
2. Flavor ID doesn't exist
3. No menus linked to this flavor
4. Menus are inactive or unavailable

**Debug Steps:**
1. First, get all flavors: `GET /api/second-flavors`
2. Use a valid ID from step 1
3. Send POST request with correct `flavour_id` parameter
4. Check database: `SELECT * FROM menus WHERE second_flavor_id = 1`

---

## Admin Routes (Protected - Require Authentication)

### Create Second Flavor
**Endpoint:** `POST /api/second-flavors`

**Headers:**
```
Authorization: Bearer {your_token}
Content-Type: multipart/form-data
```

**Request Body (Form Data):**
```
name: Spicy
image: [FILE] (optional - JPG, PNG, GIF - Max: 2MB)
```

**Response:**
```json
{
    "success": true,
    "message": "Second flavor created successfully",
    "data": {
        "id": 1,
        "name": "Spicy",
        "image": "http://localhost:8000/storage/second-flavors/spicy.jpg"
    }
}
```

### Update Second Flavor
**Endpoint:** `PUT /api/second-flavors/{id}`

**Headers:**
```
Authorization: Bearer {your_token}
Content-Type: multipart/form-data
```

### Delete Second Flavor
**Endpoint:** `DELETE /api/second-flavors/{id}`

**Headers:**
```
Authorization: Bearer {your_token}
```

### Toggle Second Flavor Status
**Endpoint:** `POST /api/second-flavors/{id}/toggle`

**Headers:**
```
Authorization: Bearer {your_token}
```

---

## Database Structure

**Table: `second_flavors`**
```sql
id, name, image, is_active, created_at, updated_at
```

**Table: `menus`**
```sql
..., second_flavor_id (foreign key to second_flavors.id), ...
```

**Relationship:**
- One Second Flavor → Many Menus
- Menu → Belongs to Second Flavor


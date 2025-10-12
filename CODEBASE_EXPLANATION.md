# Codebase Explanation

This document provides a detailed explanation of the Laravel production management system codebase, mapping Laravel concepts to vanilla PHP and OOP for developers familiar with PHP but new to Laravel.

## 📁 Project Structure Overview

```
production-management/
├── app/                    # Application logic (similar to your PHP classes)
├── database/              # Database schema and data
├── routes/                # URL routing (similar to .htaccess rules)
├── config/                # Configuration files
├── resources/             # Views and assets
└── tests/                 # Test files
```

## 🔧 Core Laravel Concepts Explained

### 1. Eloquent Models (app/Models/)

**What it is**: Eloquent models are like PHP classes that wrap database tables, but with built-in ORM functionality.

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
class User {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function find($id) {
        $result = $this->db->query("SELECT * FROM users WHERE id = ?", [$id]);
        return $result->fetch(PDO::FETCH_OBJ);
    }

    public function save($data) {
        $sql = "INSERT INTO users (name, email) VALUES (?, ?)";
        $this->db->query($sql, [$data['name'], $data['email']]);
    }
}
```

**Laravel Eloquent approach**:

```php
// Laravel Eloquent approach
class User extends Model {
    protected $fillable = ['name', 'email'];

    public function tickets() {
        return $this->hasMany(Ticket::class);
    }
}

// Usage
$user = User::find(1);           // Automatically queries database
$user->tickets;                  // Automatically loads related tickets
$user->save(['name' => 'John']); // Automatically updates database
```

**Key Laravel helpers**:

-   `$fillable`: Defines which fields can be mass-assigned (security feature)
-   `$hidden`: Fields to exclude from JSON responses
-   `$casts`: Automatically converts data types (dates, booleans, etc.)
-   Relationships: `hasMany()`, `belongsTo()`, `belongsToMany()` for database relationships

### 2. Controllers (app/Http/Controllers/)

**What it is**: Controllers handle HTTP requests and return responses, similar to PHP scripts that process form data.

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Validate input
    if (empty($name) || empty($email)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Save to database
    $db->query("INSERT INTO users (name, email) VALUES (?, ?)", [$name, $email]);

    // Return response
    http_response_code(201);
    echo json_encode(['success' => true, 'message' => 'User created']);
}
```

**Laravel Controller approach**:

```php
// Laravel Controller approach
class UserController extends Controller {
    public function store(StoreUserRequest $request) {
        $user = User::create($request->validated());
        return response()->json(['success' => true, 'data' => $user], 201);
    }
}
```

**Key Laravel helpers**:

-   `FormRequest`: Automatic validation with custom rules
-   `response()->json()`: Easy JSON responses
-   `$request->validated()`: Get only validated data
-   `User::create()`: Mass assignment with validation

### 3. Database Migrations (database/migrations/)

**What it is**: Migrations are version-controlled database schema changes, similar to SQL scripts but with rollback capability.

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$db->exec($sql);
```

**Laravel Migration approach**:

```php
// Laravel Migration approach
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamps();
});
```

**Key Laravel helpers**:

-   `Schema::create()`: Database-agnostic table creation
-   `$table->id()`: Auto-incrementing primary key
-   `$table->timestamps()`: Automatic created_at/updated_at columns
-   `$table->foreign()`: Foreign key constraints
-   Rollback capability: `php artisan migrate:rollback`

### 4. API Resources (app/Http/Resources/)

**What it is**: API Resources transform model data for API responses, similar to formatting data before sending JSON.

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
$user = $db->query("SELECT * FROM users WHERE id = ?", [$id])->fetch();
$response = [
    'id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'created_at' => date('Y-m-d H:i:s', strtotime($user['created_at']))
];
echo json_encode($response);
```

**Laravel API Resource approach**:

```php
// Laravel API Resource approach
class UserResource extends JsonResource {
    public function toArray($request) {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}

// Usage
return new UserResource($user);
```

**Key Laravel helpers**:

-   `$this->id`: Direct property access
-   `$this->created_at->toISOString()`: Automatic date formatting
-   `$this->when()`: Conditional field inclusion
-   `$this->relationLoaded()`: Check if relationships are loaded

### 5. Policies (app/Policies/)

**What it is**: Policies handle authorization logic, similar to checking user permissions before allowing actions.

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
function canUserUpdateTicket($userId, $ticketId) {
    $user = getUserById($userId);
    $ticket = getTicketById($ticketId);

    if ($user['role'] === 'admin') {
        return true;
    }

    if ($ticket['assigned_to_id'] === $userId) {
        return true;
    }

    return false;
}
```

**Laravel Policy approach**:

```php
// Laravel Policy approach
class TicketPolicy {
    public function update(User $user, Ticket $ticket) {
        return $ticket->assigned_to_id === $user->id ||
               $user->hasRole('Admin');
    }
}
```

**Key Laravel helpers**:

-   `$user->hasRole()`: Role checking with Spatie Permission
-   `$ticket->assigned_to_id`: Direct property access
-   Automatic policy resolution
-   `$this->authorize()`: Controller authorization

### 6. Form Requests (app/Http/Requests/)

**What it is**: Form Requests handle validation logic, similar to validating form data before processing.

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
$errors = [];
if (empty($_POST['name'])) {
    $errors[] = 'Name is required';
}
if (empty($_POST['email'])) {
    $errors[] = 'Email is required';
}
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email is invalid';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['errors' => $errors]);
    exit;
}
```

**Laravel Form Request approach**:

```php
// Laravel Form Request approach
class StoreUserRequest extends FormRequest {
    public function rules() {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
        ];
    }

    public function messages() {
        return [
            'name.required' => 'Name is required',
            'email.unique' => 'Email already exists',
        ];
    }
}
```

**Key Laravel helpers**:

-   `'required|string|max:255'`: Validation rules
-   `'unique:users'`: Database uniqueness check
-   `messages()`: Custom error messages
-   `$request->validated()`: Get only validated data

## 🔄 Typical Application Flow

### 1. User Registration Flow

```
1. POST /api/auth/register
   ↓
2. AuthController@register
   ↓
3. StoreUserRequest validation
   ↓
4. User::create() with hashed password
   ↓
5. Sanctum token creation
   ↓
6. JSON response with user data and token
```

### 2. Ticket Creation Flow

```
1. POST /api/tickets
   ↓
2. TicketController@store
   ↓
3. StoreTicketRequest validation
   ↓
4. TicketPolicy@create authorization
   ↓
5. Ticket::create() with relationships
   ↓
6. TicketResource transformation
   ↓
7. JSON response with ticket data
```

### 3. Work Log Approval Flow

```
1. POST /api/work-logs/{id}/approve
   ↓
2. WorkLogController@approve
   ↓
3. WorkLogPolicy@approve authorization
   ↓
4. WorkLog::update() with approval data
   ↓
5. WorkLogResource transformation
   ↓
6. JSON response with updated work log
```

## 🗄️ Database Relationships Explained

### One-to-Many Relationships

**User → Tickets**:

```php
// In User model
public function tickets() {
    return $this->hasMany(Ticket::class, 'assigned_to_id');
}

// Usage
$user = User::find(1);
$tickets = $user->tickets; // Automatically loads all tickets assigned to user
```

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
function getUserTickets($userId) {
    $sql = "SELECT * FROM tickets WHERE assigned_to_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
```

### Many-to-Many Relationships

**Tickets ↔ Tags**:

```php
// In Ticket model
public function tags() {
    return $this->belongsToMany(Tag::class, 'ticket_tags');
}

// Usage
$ticket = Ticket::find(1);
$ticket->tags()->attach([1, 2, 3]); // Attach tags
$ticket->tags()->detach([1]);       // Remove tag
$ticket->tags()->sync([2, 3]);      // Sync tags (replace all)
```

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
function attachTagsToTicket($ticketId, $tagIds) {
    foreach ($tagIds as $tagId) {
        $sql = "INSERT INTO ticket_tags (ticket_id, tag_id) VALUES (?, ?)";
        $db->prepare($sql)->execute([$ticketId, $tagId]);
    }
}
```

## 🔐 Authentication & Authorization

### Sanctum Token Authentication

**How it works**:

1. User logs in with email/password
2. System creates a personal access token
3. Token is returned to client
4. Client includes token in subsequent requests
5. Laravel validates token and loads user

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
function createAuthToken($userId) {
    $token = bin2hex(random_bytes(32));
    $sql = "INSERT INTO personal_access_tokens (user_id, token, expires_at) VALUES (?, ?, ?)";
    $db->prepare($sql)->execute([$userId, $token, date('Y-m-d H:i:s', strtotime('+1 year'))]);
    return $token;
}

function validateAuthToken($token) {
    $sql = "SELECT user_id FROM personal_access_tokens WHERE token = ? AND expires_at > NOW()";
    $stmt = $db->prepare($sql);
    $stmt->execute([$token]);
    return $stmt->fetchColumn();
}
```

### Role-Based Permissions

**How it works**:

1. Users are assigned roles (Admin, Manager, Developer, etc.)
2. Roles have specific permissions
3. Policies check user permissions before allowing actions
4. Middleware automatically applies policies

**Vanilla PHP equivalent**:

```php
// Vanilla PHP approach
function checkUserPermission($userId, $permission) {
    $sql = "SELECT p.name FROM permissions p
            JOIN role_permissions rp ON p.id = rp.permission_id
            JOIN user_roles ur ON rp.role_id = ur.role_id
            WHERE ur.user_id = ? AND p.name = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$userId, $permission]);
    return $stmt->fetchColumn() !== false;
}
```

## 🧪 Testing Strategy

### Unit Tests

**What they test**: Individual methods and functions in isolation.

**Example**:

```php
// Test user creation
public function test_can_create_user() {
    $userData = [
        'username' => 'testuser',
        'email' => 'test@example.com',
        'password' => 'password123'
    ];

    $user = User::create($userData);

    $this->assertDatabaseHas('users', [
        'username' => 'testuser',
        'email' => 'test@example.com'
    ]);
}
```

### Feature Tests

**What they test**: Complete user workflows and API endpoints.

**Example**:

```php
// Test ticket creation API
public function test_can_create_ticket() {
    $user = User::factory()->create();
    $site = Site::factory()->create();

    $response = $this->actingAs($user)
        ->postJson('/api/tickets', [
            'domain_id' => $site->id,
            'subject' => 'Test ticket',
            'priority_id' => 1
        ]);

    $response->assertStatus(201)
        ->assertJson(['success' => true]);
}
```

## 🚀 Performance Considerations

### Eager Loading

**Problem**: N+1 query problem when loading relationships.

**Solution**: Use `with()` to eager load relationships.

```php
// Bad: N+1 queries
$tickets = Ticket::all();
foreach ($tickets as $ticket) {
    echo $ticket->assignedTo->name; // Each access triggers a query
}

// Good: Eager loading
$tickets = Ticket::with('assignedTo')->get();
foreach ($tickets as $ticket) {
    echo $ticket->assignedTo->name; // No additional queries
}
```

### Database Indexing

**Important indexes**:

-   `users.email` (unique)
-   `tickets.assigned_to_id`
-   `tickets.status_id`
-   `work_log.user_id`
-   `work_log.work_date`

### Caching

**Laravel provides built-in caching**:

```php
// Cache expensive operations
$stats = Cache::remember('ticket_stats', 3600, function () {
    return Ticket::getStatistics();
});
```

## 🔧 Common Troubleshooting

### 1. Migration Issues

**Problem**: Foreign key constraint errors during migration.

**Solution**: Ensure tables are created in the correct order, or use separate migrations for foreign keys.

### 2. Permission Issues

**Problem**: Users can't access certain features.

**Solution**: Check role assignments and permission configurations.

### 3. Token Authentication Issues

**Problem**: API requests return 401 Unauthorized.

**Solution**: Verify token is included in Authorization header: `Bearer {token}`.

### 4. Relationship Loading Issues

**Problem**: N+1 query problems causing slow performance.

**Solution**: Use eager loading with `with()` method.

## 📚 Additional Resources

-   [Laravel Documentation](https://laravel.com/docs)
-   [Eloquent ORM](https://laravel.com/docs/eloquent)
-   [Laravel Sanctum](https://laravel.com/docs/sanctum)
-   [Spatie Permission](https://spatie.be/docs/laravel-permission)
-   [Laravel Testing](https://laravel.com/docs/testing)

This codebase demonstrates modern Laravel development practices while maintaining compatibility with PHP developers familiar with vanilla PHP and OOP concepts.

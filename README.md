
# Custom Moodle Web Service/API — User Creation & Bulk Course Enrollment

This plugin provides two custom external web service functions for Moodle:

1. **Create User (`local_custom_service_create_user`)**  
   Allows administrators (or integrated systems) to create Moodle users with detailed profile data, including custom profile fields and preferences.

2. **Enroll User in Multiple Courses (`local_custom_service_enroll_user_in_courses`)**  
   Enrolls an existing user (by email address) into multiple courses in one request.

---

## Installation

1. **Place the Plugin**
   - Copy the plugin folder to:
     ```
     moodle/local/custom_service/
     ```

2. **Install in Moodle**
   - Log in as an admin.
   - Go to **Site administration → Notifications**.
   - Follow prompts to complete installation.

3. **Enable Web Services**
   - Go to:
     ```
     Site administration → Advanced features
     ```
     - Enable **Web services**.

4. **Enable Protocol**
   - Go to:
     ```
     Site administration → Plugins → Web services → Manage protocols
     ```
     - Enable **REST** (or your desired protocol).

5. **Add to an External Service**
   - Go to:
     ```
     Site administration → Plugins → Web services → External services
     ```
     - Add a new service or use an existing one.
     - Add these functions:
       - `local_custom_service_create_user`
       - `local_custom_service_enroll_user_in_courses`
     - Enable the service.

6. **Generate a Token**
   - Go to:
     ```
     Site administration → Plugins → Web services → Manage tokens
     ```
     - Select a user who has:
       - `moodle/user:create` capability for `create_user`
       - `moodle/course:enrolreview` capability for `enroll_user_in_courses`
     - Generate the token.

---

## REST Request URLs

**General REST Endpoint format:**

```

[https://YOURMOODLESITE/webservice/rest/server.php?wstoken=YOURTOKEN&wsfunction=FUNCTIONNAME&moodlewsrestformat=json](https://yourmoodlesite/webservice/rest/server.php?wstoken=YOURTOKEN&wsfunction=FUNCTIONNAME&moodlewsrestformat=json)

```

---

### 1️⃣ Create User

**URL:**

```

[https://YOURMOODLESITE/webservice/rest/server.php?wstoken=YOURTOKEN&wsfunction=local_custom_service_create_user&moodlewsrestformat=json](https://yourmoodlesite/webservice/rest/server.php?wstoken=YOURTOKEN&wsfunction=local_custom_service_create_user&moodlewsrestformat=json)

```

**Method:** `POST`

**POST Body Example (JSON):**
```json
{
  "users": [
    {
      "username": "john.doe",
      "firstname": "John",
      "lastname": "Doe",
      "email": "john@example.com",
      "auth": "manual",
      "password": "StrongPass123!",
      "city": "Sydney",
      "country": "AU",
      "lang": "en",
      "createpassword": false,
      "customfields": [
        { "type": "department", "value": "IT" }
      ],
      "preferences": [
        { "type": "preference_editor", "value": "atto" }
      ]
    }
  ]
}

```

----------

### 2️⃣ Enroll User in Multiple Courses

**URL:**

```
https://YOURMOODLESITE/webservice/rest/server.php?wstoken=YOURTOKEN&wsfunction=local_custom_service_enroll_user_in_courses&moodlewsrestformat=json

```

**Method:** `POST`

**POST Body Example (JSON):**

```json
{
  "useremail": "john@example.com",
  "courseids": [2, 5, 8]
}

```

**Possible Response Example:**

```json
[
  {
    "courseid": 2,
    "status": "enrolled",
    "message": "User successfully enrolled"
  },
  {
    "courseid": 5,
    "status": "already_enrolled",
    "message": "User is already enrolled in this course"
  },
  {
    "courseid": 8,
    "status": "error",
    "message": "Manual enrollment not available for this course"
  }
]

```

----------

## Notes

-   The plugin registers two separate services:
    
    -   **Custom User Creation Service**
        
    -   **Custom User Enroll Service**
        
-   You may combine both functions into a single service if desired by adding them to the same external service in Moodle.
    
-   Ensure that the user associated with the token has the required **capabilities**.
    
-   For security, always use HTTPS when calling Moodle web services.
    

----------

## License

This plugin is licensed under the [GNU GPL v3](http://www.gnu.org/licenses/).



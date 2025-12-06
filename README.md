المشرع لادارة المستخدميين من اضافة الى تعديل الى حذف وعرض مع تسجيل الدخول والخروج بااستخدام jwt وايضا تمت اضافة الادوار admin,user وفيما يلي endpoint المستخدمة ضمن المشروع وفيما يخص الادوار لم استخدم مكتبات قمت بلعمب عن طريق middleware فقط واستخدمت formerequest لتحقق من البيانات واستخدمت resources لارجاع البينات بطريقة موحدة ومرتبة 

/////////Register
1-Register user
 Endpoind:post /api/management/user

2-Description:
Register a new user

3-Body Parmeters:
        "name",
        "email",
        "password",
        "role",
       "password_confirmation",

4-Success Response Example:
{
    "Data": {
        "id": 13,
        "name": "tarek",
        "email": "tar@gmail.com",
        "password": "$2y$12$KwjZbg99AROzAyrNbUF0u.xHOPYa57WmPBmohqmH8bn4zs11hLxB2",
        "role": "admin"
    }
}
///////////// Login

1-Logun user
 Endpoind:post /api/Login

2-Description:
Login in to system

3-Body Parmeters:
        "email",
        "password",

4-Success Response Example:

{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL2xvZ2luIiwiaWF0IjoxNzY1MDE2NzIxLCJleHAiOjE3NjUwMjAzMjEsIm5iZiI6MTc2NTAxNjcyMSwianRpIjoiQkgwME5pTW4wejN5ZTlrcyIsInN1YiI6IjEzIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.q7aCzgE7ll-JQsYMGHVU6-HJm9DP5lB4RyHAAZ6JQw4",
    "expires_in": 3600,
    "user": {
        "id": 13,
        "name": "tarek",
        "email": "tar@gmail.com",
        "password": "$2y$12$KwjZbg99AROzAyrNbUF0u.xHOPYa57WmPBmohqmH8bn4zs11hLxB2",
        "role": "admin"
    }
}
////////Update 
1-Update user
 Endpoind:put /api/management/user/{id}

2-Description:
Edit User
3-Body Parmeters:
        "name",
        "email",
        "password", 
        "password_confirmation",
        "role",

4-Success Response Example:
{
    "Data": {
        "id": 13,
        "name": "tarek",
        "email": "zeyad@gmail.com",
        "password": "$2y$12$WziU8OMbWKd6RLpAB4QBVuOV7lzE1rErviXz8r7ecqtv94d5VeN7e",
        "role": "admin"
    }
}
///////////get all
1-index user
 Endpoind:get /api/management/user

2-Description:
View all users


4-Success Response Example:
{
       "Data": 
        {
            "id": 3,
            "name": "tarek",
            "email": "tarek@gmail.com",
            "password": "$2y$12$JG2h1E3fjAboV.LpEIBco.Nyp4UCYCInEgc0/t6P657Mf73NVV0Tu",
            "role": "admin"
        },
        {
            "id": 4,
            "name": "tarek",
            "email": "tarekzeyad@gmail.com",
            "password": "$2y$12$ybycQwaC1LK7dHA7urQBwOjKKQq.UOujgL5Aiyjp9Tbo/7vQeSU3.",
            "role": "admin"
        },
}
///////Delete user
1-Delete user
 Endpoind:delete /api/management/user/{id}

2-Description:
Delete user


4-Success Response Example:
{
      {
    "message": "successfly"
    }
}
///////Show user
1-show user
 Endpoind:get /api/management/user/{id}

2-Description:
view one user


4-Success Response Example:
{
   "Data": {
        "id": 11,
        "name": "tarek",
        "email": "tareknajar@gmail.com",
        "password": "$2y$12$6ZDfbJLHlqp7PDn7Y5TNZ./4mZxp2.MXh8jt3ry0N3gkFiSnRCzta",
        "role": "user"
    }
}

///////Log out
1-Logout user
 Endpoind:post /api/logout

2-Description:
Logout user

4-Success Response Example:
{
      "message": "logged out"

}





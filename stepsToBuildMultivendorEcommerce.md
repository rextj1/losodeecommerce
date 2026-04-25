Backend Developer Assessment
Overview
You are required to build a backend API for a Vendor Product & Inventory Management System.
This system simulates a core part of the Losode platform where multiple vendors manage their products and inventory.
Your API will be consumed by a frontend application.
Evaluation Criteria
Your submission will be evaluated based on:
Cleanliness and structure of your codebase
Simplicity and clarity of your design
Proper use of backend best practices
Correctness and completeness of implementation
Handling of edge cases and data integrity
Technical Task
Build a RESTful API using Laravel (PHP) that supports a multi-vendor product system.
Core Requirements
1. Authentication
•
Vendors should be able to:

Register

Login
•
Use token-based authentication (Laravel Sanctum)
2. Vendor Product Management
A Vendor should be able to:
•
Create a product
•
Update their product
•
Delete their product
•
View all their products
Product Fields:
•
id
•
name
•
description
•
price
•
stock_quantity
•
status (active / inactive)
3. Public Product Access
Guests should be able to:
•
View all active products
•
View a single product
•
Search products by name
4. Inventory Management (Important )
•
When a product is updated:

Stock should be adjusted correctly
•
Prevent stock from going below zero
•
Ensure data consistency under concurrent updates
5. Order Simulation
Implement a simple order endpoint:
•
A user (guest or mock user) can:
o
Place an order for a product
Rules:
•
Reduce stock when order is placed
•
Reject order if stock is insufficient
•
Ensure operation is atomic (use transactions)
6. Database Design
You are expected to design proper relationships:
•
Vendors
•
Products
•
Orders
Ensure:
•
Proper normalization
•
Foreign key constraints
•
Scalable structure
7. API Standards
•
Follow RESTful conventions
•
Use proper HTTP status codes
•
Return consistent JSON responses
Bonus (Optional but Recommended)
•
Implement caching (e.g., product listing)
•
Add pagination to product endpoints
•
Write unit or feature tests
•
Use service/repository pattern
•
Dockerize the application
Submission Guidelines
•
Push your code to a public GitHub repository
•
Include a well-written README containing:
o
Setup instructions
o
API documentation
o
Design decisions and assumptions
Sample Data (Optional)
You may seed your database with:
•
At least 2 vendors
•
5–10 products per vendor
Important Notes
•
Focus on clean architecture and maintainability
•
Avoid putting all logic inside controllers
•
Pay attention to edge cases and failure handling
•
Write code as if it will be used in production Deadline
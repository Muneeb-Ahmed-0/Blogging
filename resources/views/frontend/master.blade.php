<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Blog</title>
    
    <!-- Internal CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        header {
            background-image: url('8.jpg'); /* Add your image URL here */
            background-size: cover; /* Ensures the image covers the whole header */
            background-position: center; /* Centers the image */
            color: white;
            padding: 20px 0;
            text-align: center;
        }


        header h1 {
            margin: 0;
            font-size: 36px;
        }

        header p {
            margin: 5px 0;
            font-size: 18px;
        }

        nav {
            display: flex;
            justify-content: center;
            background-color: #333; /* Dark background color */
            padding: 12px 0; /* Slightly reduced padding */
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 18px;
            text-transform: uppercase; /* Uppercase letters for a cleaner look */
            font-weight: 500; /* Slightly bold text */
            letter-spacing: 1px; /* Space between letters for a more professional look */
            transition: all 0.3s ease; /* Smooth transition for hover effects */
        }

        nav a:hover {
            background-color: #007bff; /* Bright blue on hover */
            color: white;
            border-radius: 4px; /* Rounded corners on hover */
            transform: translateY(-2px); /* Slight lift effect */
        }

        .admin-button {
            background-color: #007bff; /* Primary color */
            color: white; /* Text color */
            padding: 12px 25px; /* Increased padding for better size */
            border-radius: 25px; /* Fully rounded edges */
            text-decoration: none; /* No underline */
            font-weight: bold; /* Bold text */
            font-size: 16px; /* Slightly larger font size */
            transition: all 0.3s ease; /* Smooth transition for hover effects */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2); /* Soft shadow for depth */
            display: inline-block; /* Ensures proper spacing */
        }
    
        .admin-button:hover {
            background-color: #0056b3; /* Darker blue on hover */
            color: #fff; /* Ensure white text remains */
            transform: translateY(-3px); /* Subtle lift effect */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); /* Stronger shadow on hover */
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 20px;
        }

        /* Modal Styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4); /* Semi-transparent background */
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Could be more or less depending on the screen size */
            max-width: 800px;
            border-radius: 10px;
        }

        #modal-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .close-btn {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close-btn:hover,
        .close-btn:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }


        .blog-post {
            background-color: white;
            margin: 10px;
            padding: 20px;
            width: 30%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .blog-post img {
            width: 100%;
            border-radius: 8px;
            height: 200px;
            object-fit: cover;
        }

        .blog-post h2 {
            font-size: 24px;
            margin-top: 15px;
        }

        .blog-post p {
            font-size: 16px;
            line-height: 1.6;
            color: #666;
        }

        .blog-post a {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        .social-icons a {
            text-decoration: none;
            color: white;
            margin: 0 10px;
            font-size: 20px;
        }

        .social-icons a:hover {
            color: #ff5722;
        }

        /* Featured Posts Section */
        .featured-posts {
            background-color: #fff;
            padding: 40px 20px;
            text-align: center;
        }

        .featured-posts h2 {
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
        }

        .featured-posts .featured-post {
            display: inline-block;
            margin: 0 15px;
            width: 30%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .featured-post img {
            width: 100%;
            border-radius: 8px;
            height: 200px;
            object-fit: cover;
        }

        /* Updated About Me Section */
        .about-me {
            background-color: #fafafa;
            padding: 60px 20px;
            margin: 30px auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 1200px; /* Increased the max-width */
            text-align: center;
        }
        

        .about-me h2 {
            font-size: 36px;
            color: #333;
            margin-bottom: 20px;
        }

        .about-me-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            text-align: center;
            width: 90%; /* Adjusted to take up more space */
        }

        @media (min-width: 768px) {
            .about-me-content {
                flex-direction: row;
                text-align: left;
                width: 100%; /* Ensure it uses full width on larger screens */
            }
        }

        .about-me-content img {
            width: 300px;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
        }

        .about-me-content p {
            flex: 1;
            font-size: 18px;
            line-height: 1.8;
            color: #555;
            padding: 0 20px;
        }

        .about-me-content p span {
            font-weight: bold;
            color: #007bff;
        }

        

        .add-blog {
            background-color: #fff;
            padding: 40px 20px;
            margin: 30px auto;
            width: 80%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .add-blog h2 {
            font-size: 32px;
            margin-bottom: 15px;
            color: #333;
        }

        .add-blog p {
            font-size: 18px;
            color: #666;
            margin-bottom: 20px;
        }

        .add-blog form {
            text-align: left;
            margin: 0 auto;
            width: 60%;
        }

        .add-blog label {
            font-size: 16px;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

        .add-blog input,
        .add-blog textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        .add-blog button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .add-blog button:hover {
            background-color: #0056b3;
        }

        .newsletter {
            background-color: #007bff;
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-top: 30px;
        }

        .newsletter h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .newsletter input[type="email"] {
            padding: 10px;
            width: 250px;
            font-size: 16px;
            margin-right: 10px;
            border: none;
            border-radius: 4px;
        }

        .newsletter button {
            padding: 10px 20px;
            background-color: #ff5722;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        .comments-section {
            background-color: #fff;
            padding: 40px 20px;
            margin-top: 30px;
        }

        .comments-section h2 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #333;
        }

        .comment {
            background-color: #f4f4f4;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .comment p {
            font-size: 16px;
            color: #666;
        }

        .comment .author {
            font-weight: bold;
            color: #333;
        }
        .add-comment-form {
        background-color: #f9f9f9;
        padding: 20px;
        margin-top: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .add-comment-form h3 {
        margin-bottom: 15px;
        font-size: 20px;
        color: #333;
    }

    #add-comment-form label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    #add-comment-form input,
    #add-comment-form textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    #add-comment-form button {
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    #add-comment-form button:hover {
        background-color: #0056b3;
    }

    .error-message {
        font-size: 12px;
        color: red;
        display: none;
    }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <h1>Welcome to My Blog</h1>
        <p>Sharing insights, stories, and inspirations from everyday life.</p>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
        <a href="#">Archives</a>
        <a href="{{ route('register') }}" class="admin-button">Admin Login</a>
    </nav>

    <!-- Featured Posts Section -->
<div class="featured-posts">
    <h2>Featured Posts</h2>
    <div class="featured-post">
        <img src="1.png" alt="Featured Post 1">
        <h3>Tips for Staying Productive by Working from Home</h3>
        <p>Discover simple and effective strategies to stay focused and achieve more while working remotely.</p>
        <a href="#">Read More...</a>
    </div>
    <div class="featured-post">
        <img src="2.jpeg" alt="Featured Post 2">
        <h3>The Future of Artificial Intelligence in 2024</h3>
        <p>Explore the latest trends, innovations, and challenges in AI shaping our world.</p>
        <a href="#">Read More...</a>
    </div>
    <div class="featured-post">
        <img src="3.jpeg" alt="Featured Post 3">
        <h3>How to Create a Stunning Website Without Coding</h3>
        <p>Learn beginner-friendly ways to build beautiful websites effortlessly.</p>
        <a href="#">Read More...</a>
    </div>
</div>


        <!-- Modal for Full Blog -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2 id="modal-title"></h2>
            <img id="modal-image" src="" alt="Blog Image" />
            <p id="modal-content"></p>
        </div>
    </div>

    <!-- Blog Posts Container -->
    <div class="container">
        <!-- Blog Post 1 -->
        <div class="blog-post">
            <img src="5.jpeg" alt="Post Image">
            <h2>How to Manage Your Time Effectively</h2>
            <p>Struggling with time management? Here's a guide to help you master your schedule and achieve your goals.</p>
            <a href="#">Read More...</a>
        </div>

        <!-- Blog Post 2 -->
        <div class="blog-post">
            <img src="6.jpeg" alt="Post Image">
            <h2>5 Must-Have Tools for Aspiring Writers</h2>
            <p>Take your writing game to the next level with these essential tools.</p>
            <a href="#">Read More...</a>
        </div>

        <!-- Blog Post 3 -->
        <div class="blog-post">
            <img src="7.jpeg" alt="Post Image">
            <h2>The Secret to Building Resilience</h2>
            <p>Discover tips to stay strong and bounce back during tough times.</p>
            <a href="#">Read More...</a>
        </div>
    </div>

    <!-- About Me Section -->
    <div class="about-me">
        <h2>About Me</h2>
        <div class="about-me-content">
            <img src="4.jpeg" alt="About Me Image">
            <p>
                Hi, I'm Muhammad Muneeb Ahmed, the creator and writer behind this blog. I'm a passionate storyteller, digital enthusiast, and lifelong learner. Over the years, I've developed a deep love for writing, exploring new ideas, and sharing my experiences with the world. This blog is a space where I share my thoughts on a variety of topics including lifestyle, technology, travel, health, and personal growth.
                <br><br>
                I've always been fascinated by the power of words to connect people, spark creativity, and inspire change. Whether it's through personal stories, helpful tips, or in-depth explorations of trending topics, my goal is to provide value to my readers and help them see the world in a new light.
                <br><br>
                Thank you for visiting my blog! I hope you find the content inspiring, thought-provoking, and helpful. Don't forget to subscribe to my newsletter for updates on new posts and exclusive content. Let’s connect and grow together!
            </p>
        </div>
    </div>
    

    <div class="add-blog">
        <h2>Add Your Blog</h2>
        <p>Have something interesting to share? Submit your blog post here!</p>
        <form>
            <label for="blog-title">Blog Title:</label><br>
            <input type="text" id="blog-title" name="blog-title" placeholder="Enter your blog title" required><br><br>

            <label for="blog-content">Blog Content:</label><br>
            <textarea id="blog-content" name="blog-content" rows="6" placeholder="Write your blog content here" required></textarea><br><br>

            <label for="blog-image">Image URL:</label><br>
            <input type="url" id="blog-image" name="blog-image" placeholder="Enter image URL" required><br><br>

            <button type="submit">Submit Blog</button>
        </form>
    </div>

    <!-- Newsletter Signup Section -->
    <div class="newsletter">
        <h2>Subscribe to My Newsletter</h2>
        <p>Get the latest posts and updates delivered straight to your inbox!</p>
        <input type="email" placeholder="Enter your email">
        <button>Subscribe</button>
    </div>

    <!-- Comments Section -->
    <div class="comments-section">
    <h2>Comments</h2>
    <div id="comments-list">
        <div class="comment">
            <p class="author">John Doe:</p>
            <p>Great post! I really enjoyed reading it, especially the insights on modern web design.</p>
        </div>
        <div class="comment">
            <p class="author">Jane Smith:</p>
            <p>Thanks for sharing this article. It was very helpful in understanding the latest trends in blogging.</p>
        </div>
    </div>

    <!-- Add Comment Form -->
    <div class="add-comment-form">
        <h3>Add a Comment</h3>
        <form id="add-comment-form">
            <label for="comment-author">Name:</label>
            <input type="text" id="comment-author" placeholder="Your Name" required>
            <span class="error-message" id="name-error"></span>

            <label for="comment-text">Comment:</label>
            <textarea id="comment-text" placeholder="Write your comment here" required></textarea>
            <span class="error-message" id="comment-error"></span>

            <button type="submit">Add Comment</button>
        </form>
    </div>
</div>


    <!-- Footer -->
    <footer>
        <p>© 2024 My Blog. All rights reserved.</p>
        <div class="social-icons">
            <a href="#" target="_blank">Facebook</a>
            <a href="#" target="_blank">Twitter</a>
            <a href="#" target="_blank">Instagram</a>
        </div>
    </footer>

    <script>
    document.getElementById('add-comment-form').addEventListener('submit', function(event) {
        event.preventDefault();

        const author = document.getElementById('comment-author').value.trim();
        const comment = document.getElementById('comment-text').value.trim();

        // Error handling
        const nameError = document.getElementById('name-error');
        const commentError = document.getElementById('comment-error');
        let hasError = false;

        if (!author) {
            nameError.textContent = 'Name is required.';
            nameError.style.display = 'block';
            hasError = true;
        } else {
            nameError.style.display = 'none';
        }

        if (!comment) {
            commentError.textContent = 'Comment cannot be empty.';
            commentError.style.display = 'block';
            hasError = true;
        } else {
            commentError.style.display = 'none';
        }

        if (hasError) return;

        // Create new comment element
        const newComment = document.createElement('div');
        newComment.classList.add('comment');
        newComment.innerHTML = `
            <p class="author">${author}:</p>
            <p>${comment}</p>
        `;

        // Add the new comment to the comments list
        const commentsList = document.getElementById('comments-list');
        commentsList.appendChild(newComment);

        // Reset the form
        document.getElementById('add-comment-form').reset();
    });

    // Example: Adding a blog post dynamically
    const form = document.querySelector(".add-blog form");
    const blogContainer = document.querySelector(".container");

    form.addEventListener("submit", function(event) {
        event.preventDefault();

        // Get the values from the form
        const title = document.getElementById("blog-title").value;
        const content = document.getElementById("blog-content").value;
        const image = document.getElementById("blog-image").value;

        // Validate image URL
        const isValidImage = (url) => {
            return /\.(jpg|jpeg|png|webp|gif)$/i.test(url);
        };

        const defaultImage = "https://via.placeholder.com/300x200"; // Placeholder URL
        const finalImage = isValidImage(image) ? image : defaultImage;

        // Create new blog post element
        const newBlogPost = document.createElement("div");
        newBlogPost.classList.add("blog-post");

        // Set the content of the new blog post
        newBlogPost.innerHTML = `
            <img src="${finalImage}" alt="Post Image">
            <h2>${title}</h2>
            <p>${content}</p>
            <a href="#">Read More...</a>
        `;

        // Append the new blog post to the blog section
        blogContainer.appendChild(newBlogPost);

        // Reset the form
        form.reset();
    });

    // Open Modal with Blog Content
    document.querySelectorAll('.featured-post a').forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevents page reload
            
            // Get the data from the featured post (assuming you store title, content, image in data attributes)
            const title = link.previousElementSibling.previousElementSibling.textContent; // The title of the post
            const content = link.previousElementSibling.textContent; // The short content of the post
            const image = link.previousElementSibling.previousElementSibling.previousElementSibling.src; // The image URL

            // Set data in the modal
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-content').textContent = content;
            document.getElementById('modal-image').src = image;

            // Show the modal
            document.getElementById('modal').style.display = 'block';
        });
    });

    // Close Modal when clicking the close button
    document.querySelector('.close-btn').addEventListener('click', function() {
        document.getElementById('modal').style.display = 'none';
    });

    // Close Modal when clicking outside of the modal content
    window.addEventListener('click', function(event) {
        if (event.target === document.getElementById('modal')) {
            document.getElementById('modal').style.display = 'none';
        }
    });


    // Example: Changing footer text color on mouseover
    const footerText = document.querySelector('footer p');
    footerText.addEventListener('mouseover', function() {
        footerText.style.color = "#ff5722";
    });

    footerText.addEventListener('mouseout', function() {
        footerText.style.color = "white";
    });
</script>

    
</body>

</html>

<?php include('header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Pawfect Pawtrails</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="icon/x-icon" href="resources/Pawfect Pawtrails-4.png">
    <style>
        *::selection {
            background-color: #3d3d3d;
            color: whitesmoke;
        }
        /* Chat Circle/Toggle Button */
#chat-circle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #3d3d3d;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.3);
    z-index: 1000;
    transition: transform 0.3s ease;
}

#chat-circle:hover {
    transform: scale(1.1);
}

/* Main Chat Window */
#chat-box {
    display: none; /* Hidden by default */
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 320px;
    height: 450px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
    flex-direction: column;
    z-index: 1000;
    overflow: hidden;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Chat Header */
.chat-header {
    background: #3d3d3d;
    color: #fbf5eb;
    padding: 15px;
    font-size: 1.1rem;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Message Container */
#chat-content {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #fbf5eb;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* Bot Message Styling */
.msg-bot {
    background: #e2e2e2;
    color: #333;
    padding: 10px 14px;
    border-radius: 15px 15px 15px 0px;
    align-self: flex-start;
    max-width: 80%;
    font-size: 0.9rem;
    line-height: 1.4;
}

/* User Message Styling */
.msg-user {
    background: #3d3d3d;
    color: #fbf5eb;
    padding: 10px 14px;
    border-radius: 15px 15px 0px 15px;
    align-self: flex-end;
    max-width: 80%;
    font-size: 0.9rem;
    line-height: 1.4;
}

/* Input Area */
.chat-input-area {
    padding: 15px;
    border-top: 1px solid #eee;
    display: flex;
    background: #fff;
}

#chat-input {
    flex: 1;
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 20px;
    outline: none;
    font-size: 0.9rem;
}

#chat-input:focus {
    border-color: #3d3d3d;
}

.send-btn {
    margin-left: 8px;
    background: #3d3d3d;
    color: white;
    border: none;
    padding: 5px 15px;
    border-radius: 20px;
    cursor: pointer;
    transition: background 0.3s;
}

.send-btn:hover {
    background: #555;
}
    </style>
    
</head>
<body>
    <main style="background-color: rgb(251, 245, 235);">
        <section class="hero">
            <div class="hero-content">
                <h1>Adopt, Don't Shop</h1>
                <p>Give a loving home to a furry companion and change a life forever.</p>
                <a href="adopt.php"><button>Adopt Now</button></a>
                <a href="pet-care.php"><button>Pet Care</button></a>
            </div>
        </section>
 
        <section class="featured-pets">
            <h2>Featured Pets</h2>
            <div class="pet-cards">
                <div class="pet-card">
                    <a href="adopt.php"><img src="resources/pug-dog.png" alt="Featured Pet 1"></a>
                    <h3>Hulfy</h3>
                    <p>Pug Dog</p>
                    <a href="adopt.php" class="adopt-btn">Adopt Me</a>
                </div>
                <div class="pet-card">
                    <a href="adopt.php"><img src="resources/siamese-cat.png" alt="Featured Pet 2"></a>
                    <h3>Loafy</h3>
                    <p>Siamese Cat</p>
                    <a href="adopt.php" class="adopt-btn">Adopt Me</a>
                </div>
                <div class="pet-card">
                    <a href="adopt.php"><img src="resources/orange-cat.png" alt="Featured Pet 3"></a>
                    <h3>Simba</h3>
                    <p>Persian Cat</p>
                    <a href="adopt.php" class="adopt-btn">Adopt Me</a>
                </div>
            </div>
        </section>
 
        <section class="pet-care-products">
            <h2>Pet Care Products</h2>
            <div class="product-cards">
                <div class="product-card">
                    <a href="https://www.petsy.online/products/fabled-dry-dog-food-gentle-giants-puppy-large-breed-recipe-trial-tin-250g"><img src="resources/dog-food.png" alt="Product 1"></a>
                    <h3>Dog Food</h3>
                    <p>Premium quality dog food for all breeds.</p>
                    <a href="https://www.petsy.online/products/fabled-dry-dog-food-gentle-giants-puppy-large-breed-recipe-trial-tin-250g" class="buy-btn">Buy Now</a>
                </div>
                <div class="product-card">
                    <a href="https://goofytails.com/collections/cat-toys/products/goofy-tails-fish-cat-tree-post-2-in-1-scratch-post-and-activity-tree-for-cats-kittens"><img src="resources/cat-toy.png" alt="Product 2"></a>
                    <h3>Cat Toys</h3>
                    <p>Interactive toys to keep your feline friend entertained.</p>
                    <a href="https://goofytails.com/collections/cat-toys/products/goofy-tails-fish-cat-tree-post-2-in-1-scratch-post-and-activity-tree-for-cats-kittens" class="buy-btn">Buy Now</a>
                </div>
                <div class="product-card">
                    <a href="https://www.target.com/p/pixiepaws-6-piece-pets-grooming-set/-/A-89802539#lnk=sametab"><img src="resources/grooming-kit.png" alt="Product 3"></a>
                    <h3>Pet Grooming Kit</h3>
                    <p>Essential grooming tools for your furry pal.</p>
                    <a href="https://www.target.com/p/pixiepaws-6-piece-pets-grooming-set/-/A-89802539#lnk=sametab" class="buy-btn">Buy Now</a>
                </div>
            </div>
        </section>
 
        <section class="success-stories">
            <h2>Success Stories</h2>
            <div class="story-cards">
                <div class="story-card">
                    <a href="success-stories.php"><img src="resources/p-1.png" alt="Success Story 1"></a>
                    <h3>The Pawfect Match</h3>
                    <p>Read how a family found their forever friend at Pawfect Pawtrails.</p>
                    <a href="success-stories.php" class="read-more">Read More</a>
                </div>
                <div class="story-card">
                    <a href="success-stories.php"><img src="resources/p-2.png" alt="Success Story 2"></a>
                    <h3>A Second Chance</h3>
                    <p>Discover the heartwarming tale of a rescued pet's journey to a loving home.</p>
                    <a href="success-stories.php" class="read-more">Read More</a>
                </div>
            </div>
        </section>
 
        <section class="cta">
            <div class="cta-content">
                <h2>Join the Pawfect Pawtrails Family</h2>
                <p>Become a part of our mission to find loving homes for every pet.</p>
                <a href="donate.php"><button>Donate Now</button></a>
                <a href="volunteer.php"><button>Get Involved</button></a>
            </div>
        </section>
        <div id="chat-circle" onclick="toggleChat()">
    <img src="resources/Pawfect Pawtrails-4.png" alt="Chat" style="width: 40px;">
</div>

<div id="chat-box">
    <div class="chat-header">
        <span>Pawfect Assistant</span>
        <span onclick="toggleChat()" style="cursor:pointer; font-size: 1.2rem;">&times;</span>
    </div>
    
    <div id="chat-content">
        <div class="msg-bot">🐾 Hi there! Looking for a new best friend? Ask me anything about our pets!</div>
    </div>
    
    <div class="chat-input-area">
        <input type="text" id="chat-input" placeholder="Type a message...">
        <button class="send-btn" onclick="sendMessage()">Send</button>
    </div>
</div>
    </main>

<script>
function toggleChat() {
    const box = document.getElementById('chat-box');
    box.style.display = box.style.display === 'none' ? 'flex' : 'none';
}

async function sendMessage() {
    const input = document.getElementById('chat-input');
    const content = document.getElementById('chat-content');
    if (!input.value.trim()) return;

    // Add user message to UI
    content.innerHTML += `<div style="background: #3d3d3d; color: white; padding: 8px; border-radius: 8px; align-self: flex-end; max-width: 80%;">${input.value}</div>`;
    
    const userMsg = input.value;
    input.value = '';

    // Send to PHP Backend (Simulating Socket request)
    try {
        const response = await fetch('backend/chatbot_process.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'message=' + encodeURIComponent(userMsg)
        });
        const botMsg = await response.text();
        content.innerHTML += `<div style="background: #e2e2e2; padding: 8px; border-radius: 8px; align-self: flex-start; max-width: 80%;">${botMsg}</div>`;
        content.scrollTop = content.scrollHeight;
    } catch (e) {
        content.innerHTML += `<div style="color: red;">Error connecting to server.</div>`;
    }
}
</script>
    <script src="main.js"></script>
</body>
</html>

<?php include('footer.php'); ?>
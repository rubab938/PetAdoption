<?php include 'header.php'; ?>

<style>
.chatbox {
    width: 60%;
    margin: 30px auto;
    border: 1px solid #ccc;
    padding: 15px;
    border-radius: 8px;
    background: #f9f9f9;
}
.bot, .user {
    margin: 10px 0;
}
.bot {
    color: #000;
}
.user {
    text-align: right;
    color: #0066cc;
}
.question-btn {
    display: block;
    margin: 5px 0;
    padding: 8px;
    background: #0066cc;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.question-btn:hover {
    background: #004c99;
}
</style>

<div class="chatbox">
    <h3>Pet Adoption Help Bot 🐾</h3>

    <div id="chat">
        <div class="bot">Hello! How can I help you with pet adoption today?</div>
    </div>

    <hr>

    <!-- Predefined Questions -->
    <button class="question-btn" onclick="askQuestion('adoptionProcess', this)">
        How can I adopt a pet?
    </button>

    <button class="question-btn" onclick="askQuestion('requirements', this)">
        What are the requirements for adoption?
    </button>

    <button class="question-btn" onclick="askQuestion('fees', this)">
        Are there any adoption fees?
    </button>

    <button class="question-btn" onclick="askQuestion('petCare', this)">
        How do I take care of a pet?
    </button>

    <button class="question-btn" onclick="askQuestion('availablePets', this)">
        Which pets are available for adoption?
    </button>
</div>

<script>
function askQuestion(type, button) {
    let chat = document.getElementById("chat");

    let answers = {
        adoptionProcess: "You can adopt a pet by filling out our online adoption form and visiting our shelter for a meet-and-greet.",
        requirements: "Basic requirements include being over 18 years old, having a safe home, and agreeing to provide lifelong care.",
        fees: "Adoption fees vary depending on the pet, but they usually cover vaccinations, spaying/neutering, and basic health checks.",
        petCare: "Proper care includes feeding, regular vet check-ups, exercise, and lots of love and attention.",
        availablePets: "We have dogs, cats, rabbits, and birds currently available for adoption. Check our 'Available Pets' page for details."
    };

    // show user question
    chat.innerHTML += `<div class="user">You asked: ${button.innerText}</div>`;

    // show bot answer
    chat.innerHTML += `<div class="bot">Bot: ${answers[type]}</div>`;

    chat.scrollTop = chat.scrollHeight;
}
</script>

<?php include 'footer.php'; ?>

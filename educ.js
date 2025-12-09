/* ----------------------------------------------------------
 * MOBILE MENU TOGGLE LOGIC
 * ---------------------------------------------------------- */
const menuToggle = document.getElementById('mobile-menu'); 
const navLinksContainer = document.querySelector('.nav-links'); 
// Use optional chaining check for icon existence to prevent errors
const icon = menuToggle ? menuToggle.querySelector('i') : null; 

if (menuToggle) {
    menuToggle.addEventListener('click', () => {
        navLinksContainer.classList.toggle('active'); 
        
        // NEW: Add a class to the body to prevent scrolling when the menu is open
        document.body.classList.toggle('menu-open'); 

        if (icon) {
            if (navLinksContainer.classList.contains('active')) {
                icon.classList.replace('fa-bars', 'fa-times');
            } else {
                icon.classList.replace('fa-times', 'fa-bars');
            }
        }
    });
}


/* ----------------------------------------------------------
 * FUN FACTS DATA 
 * (Content remains unchanged)
 * ---------------------------------------------------------- */
const funFacts = [
    "Recycling one aluminum can saves enough energy to run a TV for over three hours.",
    "Composting can divert up to 30% of household waste from landfills, reducing potent methane emissions.",
    "In some major cities, simply reducing vehicle idling can significantly improve local air quality.",
    "Around 80% of the world's wastewater is discharged into the environment without adequate treatment.",
    "Heavy metals and pesticides are common soil pollutants that can take decades to break down naturally.",
    "One mature tree can absorb over 48 pounds of carbon dioxide per year.",
    "The cost of solar power has dropped by over 80% in the last decade, making it highly competitive.",
    "The world produces about 380 million tons of plastic waste yearly, with only a small fraction being recycled.",
    "A single person switching their commute from driving to cycling can save nearly a ton of CO2 emissions annually.",
    "Green buildings typically use 25% less energy and 11% less water than conventional buildings.",
    "Switching to LED lighting can save up to 80% of the electricity used by traditional incandescent bulbs.",
    "Crop rotation, a sustainable farming technique, naturally restores soil nutrients without chemical fertilizers.",
    "Communities with strong social networks recover faster from natural disasters than those without.",
    "The landfill in New York City's Fresh Kills was once the world's largest man-made structure.",
    "A concept called 'Nudge Theory' uses small incentives (like mission points) to encourage positive behavior changes.",
    "The year 2024 was one of the warmest on record globally, continuing a long-term trend.",
    "Drought is a primary factor in creating wildfire conditions, linking directly to climate and water management.",
    "Ocean micro-organisms (phytoplankton) produce up to 80% of the Earth's oxygen, making ocean health vital for air quality.",
    "A single colony of bees can pollinate 300 million flowers in a single day.",
    "The circular economy model aims for 'waste equals food,' where products are designed to be disassembled and reused."
];

/* ----------------------------------------------------------
 * QUIZ DATA
 * (Content and Answers object remain unchanged)
 * ---------------------------------------------------------- */
const quizQuestions = [
    { q: "q1", question: "What greenhouse gas is primarily released when organic waste decomposes anaerobically in landfills?", options: ["A) Carbon Dioxide", "B) Methane", "C) Nitrous Oxide"], answer: "B" },
    { q: "q2", question: "Recycling one aluminum can saves enough energy to power a TV for how long?", options: ["A) One hour", "B) Over three hours", "C) Ten minutes"], answer: "B" },
    { q: "q3", question: "What is the most effective natural solution for drawing down atmospheric carbon dioxide?", options: ["A) Solar power", "B) Ocean currents", "C) Tree planting (reforestation)"], answer: "C" },
    { q: "q4", question: "What is the primary driver of ocean acidification?", options: ["A) Oil spills", "B) Absorption of CO2 by the ocean", "C) Plastic pollution"], answer: "B" },
    { q: "q5", question: "Which term describes the process of using plants to clean up contaminated soil?", options: ["A) Bioremediation", "B) Phytoremediation", "C) Eutrophication"], answer: "B" },
    { q: "q6", question: "The 'urban heat island effect' is primarily mitigated by which feature in cities?", options: ["A) Taller buildings", "B) More concrete roads", "C) Increased tree canopy/shade"], answer: "C" },
    { q: "q7", question: "Which characteristic is NOT typical of a Green Building?", options: ["A) Use of highly efficient windows", "B) Rainwater harvesting systems", "C) Maximizing the use of virgin raw materials"], answer: "C" },
    { q: "q8", question: "What does the 'Circular Economy' model aim to eliminate?", options: ["A) Resource extraction", "B) Manufacturing processes", "C) Waste"], answer: "C" },
    { q: "q9", question: "Which form of transport is generally considered the most sustainable for individual urban commuting?", options: ["A) Electric car", "B) Public bus", "C) Cycling/Walking"], answer: "C" },
    { q: "q10", question: "What percentage of the Earth's oxygen is produced by ocean micro-organisms (phytoplankton)?", options: ["A) 10%", "B) 40%", "C) Up to 80%"], answer: "C" },
    { q: "q11", question: "Which factor directly links climate change to increased wildfire risk?", options: ["A) Increased logging", "B) Controlled burns", "C) Prolonged drought and hotter environments"], answer: "C" },
    { q: "q12", question: "Which agricultural technique minimizes the need for synthetic fertilizers by naturally restoring soil nutrients?", options: ["A) Monocropping", "B) Crop rotation", "C) Tillage"], answer: "B" },
    { q: "q13", question: "What is the term for the excessive growth of algae caused by nutrient-rich agricultural runoff in water bodies?", options: ["A) Bioremediation", "B) Eutrophication", "C) Decarbonization"], answer: "B" },
    { q: "q14", question: "What has dropped in price by over 80% in the last decade, making it a highly competitive energy source?", options: ["A) Natural gas", "B) Nuclear power", "C) Solar power"], answer: "C" },
    { q: "q15", question: "What is the practice of accomplishing the same task using less energy input?", options: ["A) Renewable Energy", "B) Energy Efficiency", "C) Carbon Capture"], answer: "B" },
    { q: "q16", question: "The vast majority (around 80%) of global plastic waste is destined for which outcome?", options: ["A) Incineration", "B) Repurposing into new materials", "C) Landfills or the environment"], answer: "C" },
    { q: "q17", question: "Which organization type is generally the fastest to recover from natural disasters?", options: ["A) Those relying heavily on external aid", "B) Those with centralized infrastructure", "C) Those with strong community social networks and cohesion"], answer: "C" },
    { q: "q18", question: "Pollinators, like bees, are most vital for maintaining which ecological concept?", options: ["A) Ocean conservation", "B) Air quality", "C) Biodiversity and food supply"], answer: "C" },
    { q: "q19", question: "What is the term for using microbes to clean up contaminated soil?", options: ["A) Phytoremediation", "B) Bioremediation", "C) Sustainable Farming"], answer: "B" },
    { q: "q20", question: "The 'Nudge Theory' often uses small, trackable achievements to encourage positive changes. What concept in the Education Hub aligns with this?", options: ["A) Air Pollution Controls", "B) Mission Points", "C) Wildfire Prevention"], answer: "B" }
];
const answers = quizQuestions.reduce((acc, current) => {
    acc[current.q] = current.answer;
    return acc;
}, {});


/* ----------------------------------------------------------
 * GET DOM ELEMENTS
 * ---------------------------------------------------------- */
const showFactsBtn = document.getElementById("showFactsBtn");
const showQuizBtn = document.getElementById("showQuizBtn");
const quizForm = document.getElementById("quizForm");
const quizResult = document.getElementById("quizResult");

// Main Panel (assuming these IDs exist in your HTML)
const mysteryPanel = document.getElementById("mysteryPanel");
const showInteractivePanelBtn = document.getElementById("showInteractivePanelBtn");
const backToMainContentBtn = document.getElementById("backToMainContentBtn");

// NEW OVERLAY ELEMENTS (You must add these IDs to your HTML)
const funFactOverlay = document.getElementById("funFactOverlay");
const overlayFactsContainer = document.getElementById("overlayFactsContainer");
const overlayFactDisplay = document.getElementById("overlayFactDisplay");
const closeFactsOverlayBtn = document.getElementById("closeFactsOverlayBtn");


/* ----------------------------------------------------------
 * CORE LOGIC FUNCTIONS
 * ---------------------------------------------------------- */

/**
 * Fun Facts Logic - REFACTORED TO USE OVERLAY
 */

const createFactButtonsOverlay = () => {
    if (!overlayFactsContainer) return;

    overlayFactsContainer.innerHTML = ''; // Clear previous buttons

    funFacts.forEach((fact, index) => {
        const btn = document.createElement("button");
        btn.textContent = `Fact ${index + 1}`;
        btn.classList.add('fact-btn'); 
        
        btn.addEventListener("click", () => {
            // Display the fact in the overlay display area
            overlayFactDisplay.textContent = fact;
        });
        overlayFactsContainer.appendChild(btn);
    });
};

const showFactsOverlay = () => {
    if (!funFactOverlay || !overlayFactDisplay) return;

    // 1. Lock background scrolling
    document.body.style.overflow = "hidden";
    
    // 2. Show the overlay
    funFactOverlay.style.display = "flex"; 
    
    // 3. Set default message
    overlayFactDisplay.textContent = "Click a fact button to reveal the detail!";
    
    // 4. Create and append the buttons to the overlay
    createFactButtonsOverlay(); 
};

const hideFactsOverlay = () => {
    if (!funFactOverlay) return;
    
    // 1. Hide the overlay
    funFactOverlay.style.display = "none";
    
    // 2. Re-enable background scrolling
    document.body.style.overflow = "auto";
};

// ------------------------------------
// EVENT LISTENERS FOR FUN FACTS
// ------------------------------------

if (showFactsBtn) {
    // Clicking the button in the main card shows the overlay
    showFactsBtn.addEventListener("click", showFactsOverlay);
}

if (closeFactsOverlayBtn) {
    // Clicking the close button hides the overlay
    closeFactsOverlayBtn.addEventListener("click", hideFactsOverlay);
}

// NOTE: The original card elements (funFactsContainer, funFactDisplay, backToMainFactsBtn) are now obsolete 
// in your previous logic and have been replaced by the overlay elements.
// The old functions 'createFactButtons' and 'hideFacts' are removed.


/**
 * Quiz Logic - Added renderQuiz function
 */
const renderQuiz = () => {
    if (!quizForm) return;

    quizForm.innerHTML = ''; 

    quizQuestions.forEach(item => {
        const questionDiv = document.createElement('div');
        questionDiv.classList.add('question');
        
        const title = document.createElement('p');
        title.innerHTML = `<strong>${item.q.toUpperCase()}.</strong> ${item.question}`;
        questionDiv.appendChild(title);
        
        item.options.forEach((optionText, index) => {
            const letter = String.fromCharCode(65 + index); 
            const label = document.createElement('label');
            label.innerHTML = `<input type="radio" name="${item.q}" value="${letter}"> ${optionText}`;
            questionDiv.appendChild(label);
        });

        quizForm.appendChild(questionDiv);
    });

    // Submit button
    const submitBtn = document.createElement('button');
    submitBtn.setAttribute('type', 'button');
    submitBtn.textContent = 'SUBMIT ANSWERS';
    submitBtn.addEventListener('click', checkQuiz);
    quizForm.appendChild(submitBtn);

    // Back button (inside form)
    const backBtn = document.createElement('button');
    backBtn.setAttribute('type', 'button');
    backBtn.classList.add('back-btn');
    backBtn.textContent = 'Go Back';
    backBtn.addEventListener('click', () => {
        if (quizForm) quizForm.style.display = 'none';
        if (showQuizBtn) showQuizBtn.style.display = 'block';
        if (quizResult) quizResult.textContent = '';
    });
    quizForm.appendChild(backBtn);
};

if (showQuizBtn) {
    showQuizBtn.addEventListener("click", () => {
        renderQuiz(); // Generates the quiz questions dynamically
        if (quizForm) quizForm.style.display = "block";
        showQuizBtn.style.display = "none";
        if (quizResult) quizResult.textContent = ''; 
    });
}

// Global function to check quiz answers
function checkQuiz() {
    let totalQuestions = 0;
    let correctAnswers = 0;
    
    document.querySelectorAll('.question').forEach(div => {
        div.style.border = '1px solid var(--glass-border)'; // Reset border
    });

    for (let q in answers) {
        totalQuestions++;
        const selected = document.querySelector(`input[name="${q}"]:checked`);
        const questionDiv = document.querySelector(`input[name="${q}"]`) ? document.querySelector(`input[name="${q}"]`).closest('.question') : null;

        if (selected && questionDiv) {
            if (selected.value === answers[q]) {
                correctAnswers++;
                questionDiv.style.border = '2px solid var(--primary-green)'; // Correct
            } else {
                questionDiv.style.border = '2px solid #ff6600'; // Incorrect
            }
        }
    }

    const percentage = ((correctAnswers / totalQuestions) * 100).toFixed(0);

    let feedback = '';
    if (correctAnswers === totalQuestions) {
        feedback = `PERFECT SCORE! You're an Eco-Expert! 🏆`;
    } else if (correctAnswers >= totalQuestions * 0.75) {
        feedback = `Great job! You scored high and know your facts! 🎉`;
    } else if (correctAnswers >= totalQuestions * 0.5) {
        feedback = `Good effort! Keep reading and learning! 👍`;
    } else {
        feedback = `Time to review the education hub! You got this! 📚`;
    }

    if (quizResult) {
        quizResult.innerHTML = 
            `<strong>${feedback}</strong><br>
            You scored ${correctAnswers} out of ${totalQuestions} (${percentage}%)!`;
    }
}
window.checkQuiz = checkQuiz; 

/**
 * Main Interactive Panel Logic (Ensuring compatibility if panel is used)
 */
if (mysteryPanel && showInteractivePanelBtn && backToMainContentBtn) {
    const resetMainPanelState = () => {
        // You'll need to define a resetPanelState function if this is used
    }

    showInteractivePanelBtn.addEventListener("click", () => {
        mysteryPanel.style.display = "block";
        showInteractivePanelBtn.style.display = "none"; 
        document.body.style.overflow = "hidden"; // Prevent background scrolling
    });

    backToMainContentBtn.addEventListener("click", () => {
        mysteryPanel.style.display = "none";
        showInteractivePanelBtn.style.display = "block";
        document.body.style.overflow = "auto"; // Re-enable background scrolling
        // resetMainPanelState(); // Uncomment if you define this function
    });
}
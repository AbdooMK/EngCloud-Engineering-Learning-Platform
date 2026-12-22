let currentQuestion = 1;
const totalQuestions = 5; // Total number of questions
const totalTime = 60; // Time in seconds
let timeRemaining = totalTime;

function startTimer() {
  const timerDisplay = document.getElementById("time");

  let timer = setInterval(function () {
    timeRemaining--;

    const minutes = Math.floor(timeRemaining / 60);
    const seconds = timeRemaining % 60;

    timerDisplay.textContent = `${minutes}:${
      seconds < 10 ? "0" : ""
    }${seconds}`;

    if (timeRemaining === 30) {
      timerDisplay.style.color = "red"; // Change color to red at 30 seconds
    }
    if (timeRemaining <= 0) {
      clearInterval(timer);
      timerDisplay.textContent = "Time's up!";
      closeExam();
    }
  }, 1000);
}
function closeExam() {
  alert("Time's up! The exam will now be closed.");
  const questions = document.querySelectorAll(".question");
  questions.forEach((question) => {
    question.style.display = "none";
  });
  document.getElementById("NP").style.display = "none";
}

function showNextButton() {
  const nextButton = document.getElementById("N");
  if (currentQuestion === totalQuestions) {
    nextButton.style.display = "none";
  } else {
    nextButton.style.display = "block";
  }
}

function nextQuestion() {
  const currentQuestionDiv = document.querySelector(
    `.question:nth-child(${currentQuestion})`
  );
  currentQuestionDiv.style.display = "none";

  currentQuestion++;
  if (currentQuestion <= totalQuestions) {
    const nextQuestionDiv = document.querySelector(
      `.question:nth-child(${currentQuestion})`
    );
    nextQuestionDiv.style.display = "block";
    showNextButton();
  }
}

function previousQuestion() {
  if (currentQuestion > 1) {
    const currentQuestionDiv = document.querySelector(
      `.question:nth-child(${currentQuestion})`
    );
    currentQuestionDiv.style.display = "none";

    currentQuestion--;
    const previousQuestionDiv = document.querySelector(
      `.question:nth-child(${currentQuestion})`
    );
    previousQuestionDiv.style.display = "block";
    showNextButton();
  }
}
startTimer();
showNextButton();

let selectedChoices = {};

      function selectChoice(question, choice) {
        if (selectedChoices[question]) {
          const prevSelectedButton = document.getElementById(
            selectedChoices[question]
          );
          prevSelectedButton.classList.remove("selected");
        }

        const currentButton = document.getElementById(`${question}${choice}`);
        currentButton.classList.add("selected");
        selectedChoices[question] = `${question}${choice}`;
      }
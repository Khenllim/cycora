/* =========================================
   CYCORA — FOCUS TIMER
   ========================================= */


/* =========================================
   ELEMENTS
   ========================================= */

const timerDisplay =
    document.getElementById('timerDisplay');

const timerMode =
    document.getElementById('timerMode');

const timerStatus =
    document.getElementById('timerStatus');

const startButton =
    document.getElementById('startButton');

const resetButton =
    document.getElementById('resetButton');

const taskSelect =
    document.getElementById('taskSelect');

const currentTask =
    document.getElementById('currentTask');

const sessionCount =
    document.getElementById('sessionCount');

const focusCard =
    document.querySelector('.focus-card');

const presets =
    document.querySelectorAll('.preset');

const customFocus =
    document.getElementById('customFocus');

const customBreak =
    document.getElementById('customBreak');

const applyCustom =
    document.getElementById('applyCustom');

const breakSuggestion =
    document.getElementById('breakSuggestion');

const newSuggestion =
    document.getElementById('newSuggestion');


/* =========================================
   TIMER VARIABLES
   ========================================= */

let focusMinutes = 25;

let breakMinutes = 5;

let secondsRemaining =
    focusMinutes * 60;

let timerInterval = null;

let isRunning = false;

let isBreak = false;

let sessionNumber = 1;


/* =========================================
   BREAK SUGGESTIONS
   ========================================= */

const breakSuggestions = [

    'Drink some water.',

    'Walk around for a few minutes.',

    'Stretch your shoulders and legs.',

    'Rest your eyes and look away from the screen.',

    'Take a few deep breaths.',

    'Listen to one song.',

    'Step away from your desk.'

];


let currentSuggestion = 0;


/* =========================================
   UPDATE TIMER DISPLAY
   ========================================= */

function updateDisplay() {

    const minutes =
        Math.floor(
            secondsRemaining / 60
        );


    const seconds =
        secondsRemaining % 60;


    timerDisplay.textContent =
        `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

}


/* =========================================
   START TIMER
   ========================================= */

function startTimer() {

    if (isRunning) {

        return;

    }


    isRunning = true;

    startButton.textContent =
        'Pause';


    timerStatus.textContent =
        isBreak
            ? 'Take your break.'
            : 'Stay focused.';


    timerInterval =
        setInterval(
            tick,
            1000
        );

}


/* =========================================
   PAUSE TIMER
   ========================================= */

function pauseTimer() {

    if (!isRunning) {

        return;

    }


    clearInterval(
        timerInterval
    );


    timerInterval = null;

    isRunning = false;

    startButton.textContent =
        'Resume';


    timerStatus.textContent =
        'Paused.';


}


/* =========================================
   TIMER TICK
   ========================================= */

function tick() {

    secondsRemaining--;


    updateDisplay();


    if (secondsRemaining <= 0) {

        completePhase();

    }

}


/* =========================================
   COMPLETE PHASE
   ========================================= */

function completePhase() {

    clearInterval(
        timerInterval
    );


    timerInterval = null;

    isRunning = false;


    if (!isBreak) {

        /*
         * Focus session completed.
         */

        isBreak = true;


        secondsRemaining =
            breakMinutes * 60;


        timerMode.textContent =
            'BREAK';


        timerStatus.textContent =
            'Nice work. Time to rest.';


        startButton.textContent =
            'Start Break';


        focusCard.classList.add(
            'break-mode'
        );


        sessionCount.textContent =
            `Session ${sessionNumber}`;


        updateCycle('break');


        showRandomSuggestion();


    } else {

        /*
         * Break completed.
         */

        isBreak = false;


        sessionNumber++;


        secondsRemaining =
            focusMinutes * 60;


        timerMode.textContent =
            'FOCUS';


        timerStatus.textContent =
            'Ready for another session.';


        startButton.textContent =
            'Start';


        focusCard.classList.remove(
            'break-mode'
        );


        sessionCount.textContent =
            `Session ${sessionNumber}`;


        updateCycle('focus');

    }


    updateDisplay();

}


/* =========================================
   RESET TIMER
   ========================================= */

function resetTimer() {

    clearInterval(
        timerInterval
    );


    timerInterval = null;

    isRunning = false;

    isBreak = false;

    secondsRemaining =
        focusMinutes * 60;


    timerMode.textContent =
        'FOCUS';


    timerStatus.textContent =
        'Ready when you are.';


    startButton.textContent =
        'Start';


    focusCard.classList.remove(
        'break-mode'
    );


    updateCycle('focus');

    updateDisplay();

}


/* =========================================
   BUTTON
   ========================================= */

startButton.addEventListener(
    'click',
    () => {

        if (isRunning) {

            pauseTimer();

        } else {

            startTimer();

        }

    }
);


resetButton.addEventListener(
    'click',
    resetTimer
);


/* =========================================
   TASK SELECTION
   ========================================= */

taskSelect.addEventListener(
    'change',
    () => {

        currentTask.textContent =
            taskSelect.value;

    }
);


/* =========================================
   PRESETS
   ========================================= */

presets.forEach(
    (preset) => {

        preset.addEventListener(
            'click',
            () => {

                presets.forEach(
                    (item) => {

                        item.classList.remove(
                            'active'
                        );

                    }
                );


                preset.classList.add(
                    'active'
                );


                focusMinutes =
                    Number(
                        preset.dataset.focus
                    );


                breakMinutes =
                    Number(
                        preset.dataset.break
                    );


                customFocus.value =
                    focusMinutes;


                customBreak.value =
                    breakMinutes;


                resetTimer();

            }
        );

    }
);


/* =========================================
   CUSTOM TIMER
   ========================================= */

applyCustom.addEventListener(
    'click',
    () => {

        const newFocus =
            Number(
                customFocus.value
            );


        const newBreak =
            Number(
                customBreak.value
            );


        if (
            newFocus < 1 ||
            newFocus > 180 ||
            newBreak < 1 ||
            newBreak > 60
        ) {

            alert(
                'Focus must be 1–180 minutes and break must be 1–60 minutes.'
            );

            return;

        }


        focusMinutes =
            newFocus;


        breakMinutes =
            newBreak;


        presets.forEach(
            (preset) => {

                preset.classList.remove(
                    'active'
                );

            }
        );


        resetTimer();

    }
);


/* =========================================
   BREAK SUGGESTION
   ========================================= */

function showRandomSuggestion() {

    let newIndex;


    do {

        newIndex =
            Math.floor(
                Math.random() *
                breakSuggestions.length
            );

    } while (
        newIndex === currentSuggestion &&
        breakSuggestions.length > 1
    );


    currentSuggestion =
        newIndex;


    breakSuggestion.textContent =
        breakSuggestions[
            currentSuggestion
        ];

}


newSuggestion.addEventListener(
    'click',
    showRandomSuggestion
);


/* =========================================
   CYCLE INDICATOR
   ========================================= */

function updateCycle(mode) {

    const steps =
        document.querySelectorAll(
            '.cycle-step'
        );


    steps.forEach(
        (step) => {

            step.classList.remove(
                'active'
            );

        }
    );


    if (mode === 'focus') {

        steps[0].classList.add(
            'active'
        );

    }


    if (mode === 'break') {

        steps[1].classList.add(
            'active'
        );

    }

}


/* =========================================
   INITIALIZE
   ========================================= */

updateDisplay();

updateCycle('focus');

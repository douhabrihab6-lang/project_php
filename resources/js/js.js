document.addEventListener('DOMContentLoaded', () => {
    const habitInput = document.getElementById('habit-input');
    const addBtn = document.getElementById('add-btn');
    const habitList = document.getElementById('habit-list');

    // Load habits from localStorage
    let habits = JSON.parse(localStorage.getItem('habits')) || [];

    // Function to render habits
    function renderHabits() {
        habitList.innerHTML = '';
        habits.forEach((habit, index) => {
            const li = document.createElement('li');
            li.innerHTML = `
                <span class="${habit.completed ? 'completed' : ''}">${habit.text}</span>
                <div>
                    <button onclick="toggleComplete(${index})">${habit.completed ? 'Undo' : 'Complete'}</button>
                    <button onclick="deleteHabit(${index})">Delete</button>
                </div>
            `;
            habitList.appendChild(li);
        });
    }

    // Add new habit
    addBtn.addEventListener('click', () => {
        const text = habitInput.value.trim();
        if (text) {
            habits.push({ text, completed: false });
            localStorage.setItem('habits', JSON.stringify(habits));
            habitInput.value = '';
            renderHabits();
        }
    });

    // Toggle complete status
    window.toggleComplete = (index) => {
        habits[index].completed = !habits[index].completed;
        localStorage.setItem('habits', JSON.stringify(habits));
        renderHabits();
    };

    // Delete habit
    window.deleteHabit = (index) => {
        habits.splice(index, 1);
        localStorage.setItem('habits', JSON.stringify(habits));
        renderHabits();
    };

    // Initial render
    renderHabits();
});
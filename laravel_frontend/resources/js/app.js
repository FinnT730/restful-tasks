import './bootstrap';

axios.defaults.baseURL = 'http://localhost:8080';
axios.defaults.headers.post['Content-Type'] = 'application/json';

function attachAccordionListeners() {
    const accordionButtons = document.querySelectorAll('[data-accordion-target]');
    accordionButtons.forEach(button => {
        // Remove existing listener to prevent duplicates
        button.removeEventListener('click', toggleAccordion);
        // Add new listener
        button.addEventListener('click', toggleAccordion);
    });
}

function toggleAccordion(event) {
    const button = event.currentTarget;
    const targetId = button.getAttribute('data-accordion-target');
    const target = document.querySelector(targetId);
    const icon = button.querySelector('[data-accordion-icon]');

    if (target) {
        const isExpanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', !isExpanded);
        target.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    attachAccordionListeners(); // Initial attachment of listeners
});


function addGroup() {
    const url = "http://localhost:8080/groups/addgroup";
    const value = document.getElementById('new_group_input').value;
    axios.post(url, {
        'name': value
    }).then(response => {
        console.log(response.data);
        location.reload(); // Reload the page after successful group creation
    }).catch(error => {
        console.error('Error adding group:', error);
        alert('Failed to add group.');
    });
}

window.addGroup = addGroup;

function addTaskToGroup(groupId) {
    const taskInput = document.getElementById(`task_input_${groupId}`);
    const taskName = taskInput.value;

    if (taskName.trim() === '') {
        alert('Task name cannot be empty!');
        return;
    }

    const url = "http://localhost:8080/tasks/addtask";
    axios.post(url, {
        'name': taskName,
        "description": "", // Description is empty for now, can be expanded later
        "group_id": groupId
    }).then(response => {
        taskInput.value = '';
        location.reload(); // For now, just reload the page
    }).catch(error => {
        console.error('Error adding task:', error);
        alert('Failed to add task.');
    });
}

window.addTaskToGroup = addTaskToGroup;

function completeTask(id) {
    const url = "http://localhost:8080/tasks/completetask";
    axios.post(url, {
        'id': id
    }).then(response => {
        location.reload(); // For now, just reload the page
    }).catch(error => {
        console.error('Error completing task:', error);
        alert('Failed to complete task.');
    });
}

window.completeTask = completeTask;

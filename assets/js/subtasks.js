// Subtasks Manager
class SubtasksManager {
    constructor(taskId) {
        this.taskId = taskId;
        this.container = document.getElementById('subtasksContainer');
        this.addButton = document.getElementById('addSubtaskBtn');
        this.input = document.getElementById('subtaskInput');
        
        if (this.container) {
            this.init();
        }
    }

    async init() {
        await this.loadSubtasks();
        this.setupEventListeners();
    }

    setupEventListeners() {
        if (this.addButton) {
            this.addButton.addEventListener('click', () => this.addSubtask());
        }
        
        if (this.input) {
            this.input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.addSubtask();
                }
            });
        }
    }

    async loadSubtasks() {
        try {
            const response = await fetch(`/api/subtasks.php?action=list&task_id=${this.taskId}`);
            const data = await response.json();
            
            if (data.success) {
                this.renderSubtasks(data.subtasks);
            }
        } catch (error) {
            console.error('Error loading subtasks:', error);
        }
    }

    renderSubtasks(subtasks) {
        if (!this.container) return;
        
        if (subtasks.length === 0) {
            this.container.innerHTML = '<p class="text-gray-500 text-sm">No subtasks yet. Add one above!</p>';
            return;
        }

        this.container.innerHTML = subtasks.map(subtask => `
            <div class="subtask-item ${subtask.is_completed ? 'completed' : ''}" data-id="${subtask.id}">
                <input 
                    type="checkbox" 
                    class="subtask-checkbox" 
                    ${subtask.is_completed ? 'checked' : ''}
                    onchange="subtasksManager.toggleSubtask(${subtask.id})"
                >
                <span class="subtask-text text-gray-800">${this.escapeHtml(subtask.title)}</span>
                <button 
                    class="subtask-delete text-red-500 hover:text-red-700 text-sm"
                    onclick="subtasksManager.deleteSubtask(${subtask.id})"
                >
                    🗑️
                </button>
            </div>
        `).join('');
    }

    async addSubtask() {
        const title = this.input.value.trim();
        if (!title) return;

        try {
            const formData = new FormData();
            formData.append('title', title);

            const response = await fetch(`/api/subtasks.php?action=add&task_id=${this.taskId}`, {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.input.value = '';
                await this.loadSubtasks();
            }
        } catch (error) {
            console.error('Error adding subtask:', error);
        }
    }

    async toggleSubtask(subtaskId) {
        try {
            const formData = new FormData();
            formData.append('subtask_id', subtaskId);

            await fetch(`/api/subtasks.php?action=toggle&task_id=${this.taskId}`, {
                method: 'POST',
                body: formData
            });
            
            await this.loadSubtasks();
        } catch (error) {
            console.error('Error toggling subtask:', error);
        }
    }

    async deleteSubtask(subtaskId) {
        if (!confirm('Delete this subtask?')) return;

        try {
            const formData = new FormData();
            formData.append('subtask_id', subtaskId);

            await fetch(`/api/subtasks.php?action=delete&task_id=${this.taskId}`, {
                method: 'POST',
                body: formData
            });
            
            await this.loadSubtasks();
        } catch (error) {
            console.error('Error deleting subtask:', error);
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Global instance
let subtasksManager = null;

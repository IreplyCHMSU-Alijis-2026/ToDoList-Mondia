<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tasks</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #f8f9fa;
            color: #202124;
            font-family: 'Google Sans', 'Inter', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 500px;
            padding: 40px 20px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: 500;
            color: #3c4043;
            margin: 0;
        }

        .task-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 1px 2px 0 rgba(60,64,67,0.302), 0 1px 3px 1px rgba(60,64,67,0.149);
            padding: 8px 0;
            margin-bottom: 24px;
        }

        .task-item {
            display: flex;
            align-items: center;
            padding: 12px 24px;
            transition: background 0.2s;
            cursor: pointer;
        }

        .task-item:hover {
            background-color: #f1f3f4;
        }

        .checkbox-container {
            margin-right: 16px;
            display: flex;
            align-items: center;
        }

        .custom-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #5f6368;
            border-radius: 50%;
            cursor: pointer;
            outline: none;
            transition: all 0.2s;
            position: relative;
        }

        .custom-checkbox:checked {
            background-color: #1a73e8;
            border-color: #1a73e8;
        }

        .custom-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 2px;
            width: 5px;
            height: 9px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .task-text {
            font-size: 14px;
            font-weight: 400;
            color: #3c4043;
            flex: 1;
        }

        .task-text.completed {
            text-decoration: line-through;
            color: #80868b;
        }

        .delete-btn {
            color: #5f6368;
            opacity: 0;
            transition: opacity 0.2s;
            padding: 8px;
            border-radius: 50%;
        }

        .task-item:hover .delete-btn {
            opacity: 1;
        }

        .delete-btn:hover {
            background-color: rgba(60,64,67,0.08);
            color: #202124;
        }

        .add-task-container {
            position: fixed;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 40px);
            max-width: 460px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px 0 rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15);
            display: flex;
            align-items: center;
            padding: 4px 16px;
        }

        .add-task-input {
            flex: 1;
            border: none;
            padding: 12px 0;
            font-size: 15px;
            outline: none;
            color: #202124;
            background: transparent;
        }

        .add-btn {
            color: #1a73e8;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .add-btn:hover {
            background-color: rgba(26,115,232,0.04);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #80868b;
        }

        .empty-state h2 {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #3c4043;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* Animations */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: slideIn 0.3s ease-out forwards;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>My Tasks</h1>
            <div id="stats" class="text-xs font-medium text-gray-500">
                <span id="completed-count">0</span> completed
            </div>
        </div>

        <div id="task-card" class="task-card hidden">
            <div id="task-list">
                <!-- Tasks will be injected here -->
            </div>
        </div>

        <div id="empty-state" class="empty-state">
            <div class="mb-4">
                <i data-lucide="clipboard-list" class="mx-auto w-12 h-12 text-gray-200"></i>
            </div>
            <h2>Clean slate</h2>
            <p>Tasks you add will appear here</p>
        </div>

        <div class="add-task-container">
            <i data-lucide="plus" class="w-5 h-5 text-blue-600 mr-3"></i>
            <input 
                type="text" 
                id="new-task" 
                placeholder="New task" 
                class="add-task-input"
            >
            <div id="add-btn" class="add-btn">Save</div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const taskList = document.getElementById('task-list');
            const taskCard = document.getElementById('task-card');
            const emptyState = document.getElementById('empty-state');
            const newTaskInput = document.getElementById('new-task');
            const addBtn = document.getElementById('add-btn');
            const completedCount = document.getElementById('completed-count');

            let tasks = JSON.parse(localStorage.getItem('tasks') || '[]');

            const saveTasks = () => {
                localStorage.setItem('tasks', JSON.stringify(tasks));
                renderTasks();
            };

            const addTask = () => {
                const text = newTaskInput.value.trim();
                if (!text) return;
                
                tasks.push({
                    id: Date.now(),
                    text: text,
                    completed: false
                });
                
                newTaskInput.value = '';
                saveTasks();
            };

            const toggleTask = (id) => {
                tasks = tasks.map(t => t.id === id ? { ...t, completed: !t.completed } : t);
                saveTasks();
            };

            const deleteTask = (id) => {
                tasks = tasks.filter(t => t.id !== id);
                saveTasks();
            };

            const renderTasks = () => {
                taskList.innerHTML = '';
                
                if (tasks.length === 0) {
                    taskCard.classList.add('hidden');
                    emptyState.classList.remove('hidden');
                } else {
                    taskCard.classList.remove('hidden');
                    emptyState.classList.add('hidden');

                    // Sort: Uncompleted first, then by ID (newest first)
                    const sortedTasks = [...tasks].sort((a, b) => {
                        if (a.completed !== b.completed) return a.completed ? 1 : -1;
                        return b.id - a.id;
                    });

                    sortedTasks.forEach(task => {
                        const div = document.createElement('div');
                        div.className = 'task-item animate-in';
                        div.innerHTML = `
                            <div class="checkbox-container">
                                <input type="checkbox" class="custom-checkbox" ${task.completed ? 'checked' : ''}>
                            </div>
                            <span class="task-text ${task.completed ? 'completed' : ''}">${task.text}</span>
                            <button class="delete-btn">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        `;

                        // Click handlers
                        div.onclick = (e) => {
                            if (e.target.closest('.delete-btn')) {
                                deleteTask(task.id);
                            } else {
                                toggleTask(task.id);
                            }
                        };
                        
                        taskList.appendChild(div);
                    });
                }

                completedCount.textContent = tasks.filter(t => t.completed).length;
                lucide.createIcons();
            };

            // Events
            addBtn.onclick = addTask;
            newTaskInput.onkeypress = (e) => {
                if (e.key === 'Enter') addTask();
            };

            // Initial render
            renderTasks();
        });
    </script>
</body>
</html>

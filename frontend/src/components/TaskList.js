import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API_URL = 'http://localhost:8000';

function TaskList({ userId, refresh }) {
  const [tasks, setTasks] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  // Fetch tasks from backend
  const fetchTasks = async () => {
    setLoading(true);
    setError('');

    try {
      const response = await axios.get(`${API_URL}/tasks`, {
        headers: {
          'user-id': userId
        }
      });

      if (response.data.success) {
        setTasks(response.data.data || []);
      }
    } catch (err) {
      if (err.response && err.response.data) {
        setError(err.response.data.message);
      } else {
        setError('Failed to load tasks');
      }
    } finally {
      setLoading(false);
    }
  };

  // Load tasks on component mount and when refresh changes
  useEffect(() => {
    fetchTasks();
  }, [userId, refresh]);

  // Mark task as complete
  const handleComplete = async (taskId) => {
    try {
      const response = await axios.patch(
        `${API_URL}/tasks/${taskId}/complete`,
        {},
        {
          headers: {
            'user-id': userId
          }
        }
      );

      if (response.data.success) {
        // Refresh task list
        fetchTasks();
      }
    } catch (err) {
      alert('Failed to complete task');
    }
  };

  // Delete task
  const handleDelete = async (taskId) => {
    if (!window.confirm('Are you sure you want to delete this task?')) {
      return;
    }

    try {
      const response = await axios.delete(
        `${API_URL}/tasks/${taskId}`,
        {
          headers: {
            'user-id': userId
          }
        }
      );

      if (response.data.success) {
        // Refresh task list
        fetchTasks();
      }
    } catch (err) {
      alert('Failed to delete task');
    }
  };

  // Format date
  const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
  };

  if (loading) {
    return (
      <div className="task-list-container">
        <h2>My Tasks</h2>
        <p className="loading-text">Loading tasks...</p>
      </div>
    );
  }

  return (
    <div className="task-list-container">
      <h2>My Tasks ({tasks.length})</h2>
      
      {error && <div className="error-message">{error}</div>}

      {tasks.length === 0 ? (
        <div className="no-tasks">
          <p>No tasks yet. Create your first task above!</p>
        </div>
      ) : (
        <div className="tasks-grid">
          {tasks.map(task => (
            <div 
              key={task.id} 
              className={`task-card ${task.isCompleted ? 'completed' : ''}`}
            >
              <div className="task-header">
                <h3>{task.title}</h3>
                {task.isCompleted && (
                  <span className="completed-badge">✓ Completed</span>
                )}
              </div>

              {task.description && (
                <p className="task-description">{task.description}</p>
              )}

              <div className="task-footer">
                <span className="task-date">
                  Created: {formatDate(task.createdAt)}
                </span>

                <div className="task-actions">
                  {!task.isCompleted && (
                    <button
                      onClick={() => handleComplete(task.id)}
                      className="complete-btn"
                      title="Mark as complete"
                    >
                      ✓ Complete
                    </button>
                  )}
                  
                  <button
                    onClick={() => handleDelete(task.id)}
                    className="delete-btn"
                    title="Delete task"
                  >
                    🗑️ Delete
                  </button>
                </div>
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

export default TaskList;

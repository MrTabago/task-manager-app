import React, { useState } from 'react';
import axios from 'axios';

const API_URL = 'http://localhost:8000';

function TaskForm({ userId, onTaskCreated }) {
  const [formData, setFormData] = useState({
    title: '',
    description: ''
  });

  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  // Handle input changes
  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
    setError('');
    setSuccess('');
  };

  // Handle form submission
  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');
    setSuccess('');

    // Validation
    if (!formData.title.trim()) {
      setError('Task title is required');
      setLoading(false);
      return;
    }

    try {
      // Send request to create task
      const response = await axios.post(
        `${API_URL}/tasks`,
        {
          title: formData.title,
          description: formData.description
        },
        {
          headers: {
            'user-id': userId
          }
        }
      );

      if (response.data.success) {
        setSuccess('Task created successfully!');
        
        // Clear form
        setFormData({
          title: '',
          description: ''
        });

        // Notify parent component to refresh task list
        onTaskCreated();

        // Clear success message after 2 seconds
        setTimeout(() => {
          setSuccess('');
        }, 2000);
      }

    } catch (err) {
      if (err.response && err.response.data) {
        setError(err.response.data.message);
      } else {
        setError('Failed to create task. Please try again.');
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="task-form-container">
      <h2>Create New Task</h2>
      
      <form onSubmit={handleSubmit}>
        <div className="form-group">
          <input
            type="text"
            name="title"
            value={formData.title}
            onChange={handleChange}
            placeholder="Task title *"
            disabled={loading}
          />
        </div>

        <div className="form-group">
          <textarea
            name="description"
            value={formData.description}
            onChange={handleChange}
            placeholder="Task description (optional)"
            rows="4"
            disabled={loading}
          />
        </div>

        {error && <div className="error-message">{error}</div>}
        {success && <div className="success-message">{success}</div>}

        <button 
          type="submit" 
          className="submit-btn"
          disabled={loading}
        >
          {loading ? 'Creating...' : '+ Add Task'}
        </button>
      </form>
    </div>
  );
}

export default TaskForm;

import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API_URL = 'http://localhost:8000';

function Dashboard({ userId, userName, onNavigate }) {
  const [stats, setStats] = useState({
    total: 0,
    completed: 0,
    pending: 0
  });
  const [recentTasks, setRecentTasks] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchDashboardData();
  }, [userId]);

  const fetchDashboardData = async () => {
    try {
      const response = await axios.get(`${API_URL}/tasks`, {
        headers: { 'user-id': userId }
      });

      if (response.data.success) {
        const tasks = response.data.data || [];
        
        // Calculate statistics
        const total = tasks.length;
        const completed = tasks.filter(t => t.isCompleted).length;
        const pending = total - completed;

        setStats({ total, completed, pending });
        
        // Get 5 most recent tasks
        setRecentTasks(tasks.slice(0, 5));
      }
    } catch (err) {
      console.error('Failed to fetch dashboard data', err);
    } finally {
      setLoading(false);
    }
  };

  const formatDate = (dateString) => {
    const options = { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString(undefined, options);
  };

  if (loading) {
    return <div className="loading-screen">Loading dashboard...</div>;
  }

  return (
    <div className="dashboard">
      <div className="dashboard-header">
        <h1>Welcome back, {userName}! 👋</h1>
        <p className="dashboard-subtitle">Here's what's happening with your tasks</p>
      </div>

      {/* Statistics Cards */}
      <div className="stats-grid">
        <div className="stat-card stat-total">
          <div className="stat-icon">📊</div>
          <div className="stat-content">
            <h3 className="stat-number">{stats.total}</h3>
            <p className="stat-label">Total Tasks</p>
          </div>
        </div>

        <div className="stat-card stat-pending">
          <div className="stat-icon">⏳</div>
          <div className="stat-content">
            <h3 className="stat-number">{stats.pending}</h3>
            <p className="stat-label">Pending Tasks</p>
          </div>
        </div>

        <div className="stat-card stat-completed">
          <div className="stat-icon">✅</div>
          <div className="stat-content">
            <h3 className="stat-number">{stats.completed}</h3>
            <p className="stat-label">Completed</p>
          </div>
        </div>

        <div className="stat-card stat-progress">
          <div className="stat-icon">📈</div>
          <div className="stat-content">
            <h3 className="stat-number">
              {stats.total > 0 ? Math.round((stats.completed / stats.total) * 100) : 0}%
            </h3>
            <p className="stat-label">Completion Rate</p>
          </div>
        </div>
      </div>

      {/* Quick Actions */}
      <div className="quick-actions">
        <h2>Quick Actions</h2>
        <div className="action-buttons">
          <button 
            className="action-btn action-create"
            onClick={() => onNavigate('create')}
          >
            <span className="action-icon">➕</span>
            <div className="action-content">
              <h3>Create New Task</h3>
              <p>Add a new task to your list</p>
            </div>
          </button>

          <button 
            className="action-btn action-view"
            onClick={() => onNavigate('tasks')}
          >
            <span className="action-icon">📋</span>
            <div className="action-content">
              <h3>View All Tasks</h3>
              <p>See all your tasks at once</p>
            </div>
          </button>
        </div>
      </div>

      {/* Recent Tasks */}
      {recentTasks.length > 0 && (
        <div className="recent-tasks-section">
          <div className="section-header">
            <h2>Recent Tasks</h2>
            <button 
              className="view-all-link"
              onClick={() => onNavigate('tasks')}
            >
              View All →
            </button>
          </div>
          
          <div className="recent-tasks-list">
            {recentTasks.map(task => (
              <div 
                key={task.id} 
                className={`recent-task-item ${task.isCompleted ? 'completed' : ''}`}
              >
                <div className="task-status-indicator">
                  {task.isCompleted ? '✓' : '○'}
                </div>
                <div className="task-info">
                  <h4>{task.title}</h4>
                  {task.description && (
                    <p className="task-desc">{task.description.substring(0, 50)}{task.description.length > 50 ? '...' : ''}</p>
                  )}
                  <span className="task-time">{formatDate(task.createdAt)}</span>
                </div>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* Empty State */}
      {stats.total === 0 && (
        <div className="empty-state">
          <div className="empty-icon">📝</div>
          <h3>No tasks yet!</h3>
          <p>Start by creating your first task</p>
          <button 
            className="btn-primary"
            onClick={() => onNavigate('create')}
          >
            Create Your First Task
          </button>
        </div>
      )}
    </div>
  );
}

export default Dashboard;

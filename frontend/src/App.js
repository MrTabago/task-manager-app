import React, { useState } from 'react';
import './App.css';
import Signup from './components/Signup';
import Login from './components/Login';
import Dashboard from './components/Dashboard';
import TaskList from './components/TaskList';
import TaskForm from './components/TaskForm';

function App() {
  // State to track if user is logged in and store user ID
  const [userId, setUserId] = useState(null);
  const [userName, setUserName] = useState('');
  const [refreshTasks, setRefreshTasks] = useState(false);
  const [showLogin, setShowLogin] = useState(true);
  const [currentView, setCurrentView] = useState('dashboard'); // dashboard, tasks, create

  // Handle successful signup
  const handleSignupSuccess = (id, name) => {
    setUserId(id);
    setUserName(name);
    setCurrentView('dashboard');
  };

  // Handle successful login
  const handleLoginSuccess = (id, name) => {
    setUserId(id);
    setUserName(name);
    setCurrentView('dashboard');
  };

  // Handle logout
  const handleLogout = () => {
    setUserId(null);
    setUserName('');
    setShowLogin(true);
    setCurrentView('dashboard');
  };

  // Trigger task list refresh
  const handleTaskCreated = () => {
    setRefreshTasks(!refreshTasks);
    // Switch to tasks view after creating
    setCurrentView('tasks');
  };

  // Switch between login and signup
  const switchToSignup = () => {
    setShowLogin(false);
  };

  const switchToLogin = () => {
    setShowLogin(true);
  };

  // Render current view
  const renderView = () => {
    switch (currentView) {
      case 'dashboard':
        return <Dashboard userId={userId} userName={userName} onNavigate={setCurrentView} />;
      case 'tasks':
        return <TaskList userId={userId} refresh={refreshTasks} />;
      case 'create':
        return <TaskForm userId={userId} onTaskCreated={handleTaskCreated} />;
      default:
        return <Dashboard userId={userId} userName={userName} onNavigate={setCurrentView} />;
    }
  };

  return (
    <div className="App">
      {!userId ? (
        // Authentication screens
        <div>
          <header className="App-header">
            <h1>📝 Task Manager</h1>
          </header>
          <main className="App-main">
            {showLogin ? (
              <Login 
                onLoginSuccess={handleLoginSuccess} 
                onSwitchToSignup={switchToSignup}
              />
            ) : (
              <Signup 
                onSignupSuccess={handleSignupSuccess}
                onSwitchToLogin={switchToLogin}
              />
            )}
          </main>
        </div>
      ) : (
        // Main app with navigation
        <div className="app-container">
          {/* Top Navigation Bar */}
          <header className="top-nav">
            <div className="nav-brand">
              <h1>📝 Task Manager</h1>
            </div>
            <div className="nav-user">
              <span className="user-welcome">Welcome, {userName}!</span>
              <button onClick={handleLogout} className="logout-btn">
                Logout
              </button>
            </div>
          </header>

          <div className="main-content">
            {/* Side Navigation */}
            <aside className="side-nav">
              <nav>
                <button 
                  className={`nav-item ${currentView === 'dashboard' ? 'active' : ''}`}
                  onClick={() => setCurrentView('dashboard')}
                >
                  <span className="nav-icon">🏠</span>
                  <span className="nav-text">Dashboard</span>
                </button>

                <button 
                  className={`nav-item ${currentView === 'tasks' ? 'active' : ''}`}
                  onClick={() => setCurrentView('tasks')}
                >
                  <span className="nav-icon">📋</span>
                  <span className="nav-text">My Tasks</span>
                </button>

                <button 
                  className={`nav-item ${currentView === 'create' ? 'active' : ''}`}
                  onClick={() => setCurrentView('create')}
                >
                  <span className="nav-icon">➕</span>
                  <span className="nav-text">Create Task</span>
                </button>
              </nav>

              <div className="nav-footer">
                <div className="user-profile">
                  <div className="profile-avatar">
                    {userName.charAt(0).toUpperCase()}
                  </div>
                  <div className="profile-info">
                    <p className="profile-name">{userName}</p>
                    <p className="profile-status">Active</p>
                  </div>
                </div>
              </div>
            </aside>

            {/* Main Content Area */}
            <main className="content-area">
              {renderView()}
            </main>
          </div>
        </div>
      )}
    </div>
  );
}

export default App;

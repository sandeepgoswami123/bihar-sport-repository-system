// Action Logger for Athlete Management
class ActionLogger {
    constructor() {
        this.logs = [];
        this.maxLogs = 100;
    }
    
    log(level, action, data) {
        const timestamp = new Date().toISOString();
        const logEntry = {
            timestamp,
            level,
            action,
            data,
            userAgent: navigator.userAgent,
            url: window.location.href
        };
        
        this.logs.unshift(logEntry);
        if (this.logs.length > this.maxLogs) {
            this.logs.pop();
        }
        
        // Console output with proper formatting
        const style = this.getLogStyle(level);
        console.log(`%c[${timestamp}] ${level.toUpperCase()}: ${action}`, style, data);
        
        // Store in localStorage for debugging
        try {
            localStorage.setItem('athleteActionLogs', JSON.stringify(this.logs.slice(0, 50)));
        } catch (e) {
            // Ignore localStorage errors
        }
    }
    
    getLogStyle(level) {
        const styles = {
            info: 'color: #007bff; font-weight: bold;',
            success: 'color: #28a745; font-weight: bold;',
            warning: 'color: #ffc107; font-weight: bold;',
            error: 'color: #dc3545; font-weight: bold;'
        };
        return styles[level] || styles.info;
    }
    
    info(action, data) { this.log('info', action, data); }
    success(action, data) { this.log('success', action, data); }
    warning(action, data) { this.log('warning', action, data); }
    error(action, data) { this.log('error', action, data); }
    
    getLogs() { return this.logs; }
    clearLogs() { 
        this.logs = []; 
        localStorage.removeItem('athleteActionLogs');
    }
}

// Initialize global logger
window.athleteLogger = new ActionLogger();
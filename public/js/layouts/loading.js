/*
 * GAMECORE HUD Loading Overlay Interaction Script
 * Layout-Specific Component Interactions
 */

window.triggerLoadingScreen = (onComplete, welcomeMessage) => {
    const authMainPanel = document.getElementById('auth-main-panel');
    const authLoadingOverlay = document.getElementById('auth-loading');
    
    if (authMainPanel && authLoadingOverlay) {
        authMainPanel.style.display = 'none';
        authLoadingOverlay.style.display = 'flex';
        
        const progressBar = document.getElementById('loading-bar');
        const percentageText = document.getElementById('loading-percentage');
        const statusText = document.getElementById('loading-status');
        
        let percentage = 0;
        const duration = 2400; // 2.4 seconds total loading
        const intervalTime = 30; // Update every 30ms
        const steps = duration / intervalTime;
        const stepIncrement = 100 / steps;
        
        const timer = setInterval(() => {
            percentage += stepIncrement;
            if (percentage >= 100) {
                percentage = 100;
                clearInterval(timer);
                
                if (progressBar) progressBar.style.width = '100%';
                if (percentageText) percentageText.textContent = '100%';
                if (statusText) statusText.textContent = welcomeMessage || 'CONNECTION COMPLETED. ACCESS GRANTED.';
                
                setTimeout(() => {
                    onComplete();
                }, 500); // Small wait at 100%
            } else {
                const roundedPercent = Math.floor(percentage);
                if (progressBar) progressBar.style.width = `${roundedPercent}%`;
                if (percentageText) percentageText.textContent = `${roundedPercent}%`;
                
                // Update status label text based on percentage range
                if (roundedPercent < 25) {
                    if (statusText) statusText.textContent = 'ESTABLISHING SECURE GATEWAY LINK...';
                } else if (roundedPercent < 50) {
                    if (statusText) statusText.textContent = 'RETRIEVING ENCRYPTED USER PROFILE INDEX...';
                } else if (roundedPercent < 75) {
                    if (statusText) statusText.textContent = 'SYNCHRONIZING CENTRAL ENGINES AUTHENTICATOR...';
                } else {
                    if (statusText) statusText.textContent = 'GENERATING LOCAL PLAYER ACCESS PROTOCOL KEYS...';
                }
            }
        }, intervalTime);
    } else {
        // Fallback if elements aren't found
        onComplete();
    }
};

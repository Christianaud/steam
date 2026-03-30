<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Démonstration API TRSteam</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        header { background: #2c3e50; color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; }
        h1 { margin: 0; }
        .subtitle { opacity: 0.8; }
        .dashboard { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .card h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #34495e; }
        input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 6px; font-size: 16px; }
        input:focus { border-color: #3498db; outline: none; }
        button { background: #3498db; color: white; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background 0.3s; margin: 5px; }
        button:hover { background: #2980b9; }
        .btn-success { background: #27ae60; }
        .btn-success:hover { background: #219653; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
        .btn-warning { background: #f39c12; }
        .btn-warning:hover { background: #d35400; }
        .token-display { background: #f8f9fa; border: 2px dashed #3498db; padding: 15px; border-radius: 6px; font-family: monospace; word-break: break-all; margin: 15px 0; font-size: 12px; }
        .hidden { display: none; }
        .message { padding: 15px; border-radius: 6px; margin: 15px 0; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .game-card { border-left: 4px solid #3498db; padding: 15px; margin: 10px 0; background: #f8f9fa; border-radius: 4px; }
        .game-card h3 { margin: 0 0 10px 0; color: #2c3e50; }
        .game-card p { margin: 5px 0; color: #555; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; }
        .debug-info { background: #2c3e50; color: white; padding: 10px; border-radius: 5px; font-family: monospace; font-size: 12px; overflow: auto; max-height: 200px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🎮 TRSteam - Démonstration API</h1>
            <p class="subtitle">Testez votre UsagerAPIController et JeuAPIController en temps réel</p>
        </header>
        
        <div class="dashboard">
            <!-- Section Authentification -->
            <div class="card">
                <h2>🔐 Authentification (UsagerAPIController)</h2>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="admin@example.com" value="admin@trsteam.com">
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" placeholder="Votre mot de passe" value="password">
                </div>
                
                <button onclick="login()">Se connecter</button>
                
                <div id="loginMessage" class="message"></div>
                
                <div id="authSection" class="hidden">
                    <h3>✅ Token d'authentification</h3>
                    <div class="token-display" id="tokenDisplay"></div>
                    
                    <div class="actions">
                        <button class="btn-success" onclick="getJeux()"> Récupérer les jeux</button>
                        <button class="btn-warning" onclick="refreshToken()"> Renouveler Token</button>
                        <button class="btn-danger" onclick="logout()"> Déconnexion</button>
                    </div>
                </div>
            </div>
            
            <!-- Section Résultats -->
            <div class="card">
                <h2>📊 Résultats (JeuAPIController)</h2>
                
                <div id="status" class="message info">
                    ⏳ En attente d'authentification...
                </div>
                
                <div id="gamesList">
                    <div class="message info">
                        Les jeux s'afficheront ici après connexion...
                    </div>
                </div>
                
                <div id="apiResponse" class="message hidden"></div>
                
                <div id="debugSection" class="hidden">
                    <h3>🐛 Informations de débogage</h3>
                    <div class="debug-info" id="debugInfo"></div>
                </div>
            </div>
        </div>
        
        <!-- Section Informations API -->
        <div class="card" style="grid-column: 1 / -1; margin-top: 30px;">
            <h2> Informations sur les endpoints testés</h2>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                <div>
                    <h3>POST /api/login</h3>
                    <p><strong>Controller:</strong> UsagerAPIController::login()</p>
                    <p><strong>Retourne:</strong> Token Bearer</p>
                </div>
                <div>
                    <h3>GET /api/jeux</h3>
                    <p><strong>Controller:</strong> JeuAPIController::index()</p>
                    <p><strong>Protégé:</strong> Requiert authentication</p>
                    <p><strong>Colonnes:</strong> titre, description, dateSortie, etc.</p>
                </div>
                <div>
                    <h3>POST /api/refresh-token</h3>
                    <p><strong>Controller:</strong> UsagerAPIController::refreshToken()</p>
                    <p><strong>Protégé:</strong> Requiert token actuel</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // URL de base de l'API
        const API_BASE = window.location.origin + '/api';
        
        // Variables globales
        let currentToken = localStorage.getItem('trsteam_api_token');
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            if (currentToken) {
                showAuthSection();
                updateStatus('✅ Token trouvé dans le localStorage', 'success');
                testToken();
            } else {
                updateStatus('🔒 Veuillez vous authentifier pour accéder aux données', 'info');
            }
        });
        
        // Fonctions d'affichage
        function updateStatus(message, type = 'info') {
            const statusEl = document.getElementById('status');
            statusEl.className = `message ${type}`;
            statusEl.innerHTML = message;
        }
        
        function showAuthSection() {
            document.getElementById('authSection').classList.remove('hidden');
            document.getElementById('tokenDisplay').textContent = currentToken ? 
                currentToken.substring(0, 50) + '...' : 'Aucun token';
        }
        
        function hideAuthSection() {
            document.getElementById('authSection').classList.add('hidden');
        }
        
        function showDebugInfo(info) {
            document.getElementById('debugSection').classList.remove('hidden');
            document.getElementById('debugInfo').textContent = info;
        }
        
        // 1. LOGIN
        async function login() {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                showMessage('loginMessage', '⚠️ Veuillez remplir tous les champs', 'error');
                return;
            }
            
            updateStatus('⏳ Connexion en cours...', 'info');
            
            try {
                const response = await axios.post(`${API_BASE}/login`, {
                    email: email,
                    password: password
                });
                
                currentToken = response.data.token;
                localStorage.setItem('trsteam_api_token', currentToken);
                
                showAuthSection();
                showMessage('loginMessage', `✅ Connecté avec succès! Token reçu.`, 'success');
                updateStatus('✅ Authentification réussie! Vous pouvez maintenant accéder aux jeux.', 'success');
                
            } catch (error) {
                const message = error.response?.data?.message || 'Erreur de connexion';
                showMessage('loginMessage', `❌ ${message}`, 'error');
                updateStatus(`❌ Échec de l'authentification: ${message}`, 'error');
            }
        }
        
        // 2. RÉCUPÉRER LES JEUX (adapté à votre structure)
        async function getJeux() {
            if (!currentToken) {
                updateStatus('❌ Vous devez d\'abord vous connecter', 'error');
                return;
            }
            
            updateStatus('⏳ Récupération des jeux en cours...', 'info');
            document.getElementById('gamesList').innerHTML = '<div class="message info">⏳ Chargement des jeux...</div>';
            
            try {
                const response = await axios.get(`${API_BASE}/jeux`, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                
                console.log('✅ Réponse API reçue:', response.data);
                
                // Afficher les informations de débogage
                showDebugInfo(JSON.stringify(response.data, null, 2));
                
                // Afficher les jeux
                displayGames(response.data);
                
                showApiResponse('GET /api/jeux', response, 'success');
                updateStatus(`✅ ${response.data.length} jeux récupérés avec succès!`, 'success');
                
            } catch (error) {
                console.error('❌ Erreur:', error);
                const status = error.response?.status;
                let message = 'Erreur inconnue';
                
                if (status === 401) {
                    message = 'Token invalide ou expiré. Veuillez vous reconnecter.';
                    localStorage.removeItem('trsteam_api_token');
                    hideAuthSection();
                } else if (status === 404) {
                    message = 'Endpoint non trouvé. Vérifiez vos routes.';
                } else {
                    message = error.message;
                }
                
                showApiResponse('GET /api/jeux', error.response || error, 'error');
                updateStatus(`❌ ${message}`, 'error');
                document.getElementById('gamesList').innerHTML = 
                    `<div class="message error">❌ Erreur: ${message}</div>`;
            }
        }
        
        // 3. AFFICHER LES JEUX (adapté à votre structure de colonnes)
        function displayGames(games) {
            const container = document.getElementById('gamesList');
            
            if (!games || games.length === 0) {
                container.innerHTML = '<div class="message info">📭 Aucun jeu trouvé dans la base de données</div>';
                return;
            }
            
            // Vérifier la structure des données
            console.log('Premier jeu:', games[0]);
            console.log('Colonnes disponibles:', Object.keys(games[0]));
            
            let html = `<h3>🎮 ${games.length} Jeux disponibles</h3>`;
            
            games.forEach((game, index) => {
                // Utilisez les noms EXACTS de vos colonnes
                const titre = game.titre || game.nom || 'Sans titre';
                const description = game.description || 'Aucune description';
                const dateSortie = game.dateSortie ? new Date(game.dateSortie).toLocaleDateString('fr-FR') : 'Date inconnue';
                const urlTelechargement = game.url_telechargement || 'Non disponible';
                const groupeId = game.groupe_id || 'N/A';
                const typeId = game.type_id || 'N/A';
                const ageMin = game.age_min || 'Tous publics';
                
                html += `
                    <div class="game-card">
                        <h3>${titre}</h3>
                        <p><strong>Description:</strong> ${description.substring(0, 150)}${description.length > 150 ? '...' : ''}</p>
                        <p><strong>Date de sortie:</strong> ${dateSortie}</p>
                        <p><strong>Âge minimum:</strong> ${ageMin}</p>
                        <p><strong>URL de téléchargement:</strong> 
                            ${urlTelechargement !== 'Non disponible' ? 
                                `<a href="${urlTelechargement}" target="_blank">${urlTelechargement.substring(0, 50)}...</a>` : 
                                'Non disponible'}
                        </p>
                        <p><strong>Groupe ID:</strong> ${groupeId}</p>
                        <p><strong>Type ID:</strong> ${typeId}</p>
                        <p><small><strong>ID:</strong> ${game.id} | <strong>Créé le:</strong> ${game.created_at ? new Date(game.created_at).toLocaleDateString('fr-FR') : 'N/A'}</small></p>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }
        
        // 4. RENOUVELER LE TOKEN
        async function refreshToken() {
            if (!currentToken) {
                showMessage('loginMessage', '❌ Aucun token à renouveler', 'error');
                return;
            }
            
            updateStatus('⏳ Renouvellement du token en cours...', 'info');
            
            try {
                const response = await axios.post(`${API_BASE}/refresh-token`, {}, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                
                currentToken = response.data.token;
                localStorage.setItem('trsteam_api_token', currentToken);
                
                document.getElementById('tokenDisplay').textContent = currentToken.substring(0, 50) + '...';
                showMessage('loginMessage', '✅ Token renouvelé avec succès!', 'success');
                showApiResponse('POST /api/refresh-token', response, 'success');
                updateStatus('✅ Token renouvelé! Prêt pour de nouvelles requêtes.', 'success');
                
            } catch (error) {
                showApiResponse('POST /api/refresh-token', error.response || error, 'error');
                updateStatus('❌ Échec du renouvellement du token', 'error');
            }
        }
        
        // 5. DÉCONNEXION
        async function logout() {
            if (!currentToken) {
                showMessage('loginMessage', '❌ Vous n\'êtes pas connecté', 'error');
                return;
            }
            
            updateStatus('⏳ Déconnexion en cours...', 'info');
            
            try {
                await axios.post(`${API_BASE}/logout`, {}, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                
                // Succès - nettoyage côté client
                cleanupAfterLogout();
                
            } catch (error) {
                // Même en cas d'erreur, on nettoie côté client
                cleanupAfterLogout();
            }
        }
        
        // 6. TESTER LE TOKEN
        async function testToken() {
            try {
                await axios.get(`${API_BASE}/jeux`, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                updateStatus('✅ Token valide détecté. Prêt à utiliser l\'API.', 'success');
            } catch (error) {
                if (error.response?.status === 401) {
                    updateStatus('⚠️ Token expiré. Veuillez vous reconnecter.', 'error');
                    localStorage.removeItem('trsteam_api_token');
                    hideAuthSection();
                }
            }
        }
        
        // 7. FONCTION DE DÉBOGAGE
        async function debugApi() {
            updateStatus('🐛 Débogage de l\'API en cours...', 'info');
            
            try {
                // Test 1: Vérifier la connexion
                const test1 = await axios.get(`${API_BASE}/jeux`, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                
                let debugInfo = `✅ API fonctionnelle\n`;
                debugInfo += `Status: ${test1.status}\n`;
                debugInfo += `Nombre de jeux: ${test1.data.length}\n\n`;
                
                if (test1.data.length > 0) {
                    debugInfo += `📋 Structure du premier jeu:\n`;
                    const firstGame = test1.data[0];
                    Object.keys(firstGame).forEach(key => {
                        debugInfo += `  ${key}: ${typeof firstGame[key]} = ${JSON.stringify(firstGame[key])}\n`;
                    });
                }
                
                showDebugInfo(debugInfo);
                updateStatus('✅ Débogage terminé - voir informations ci-dessous', 'success');
                
            } catch (error) {
                showDebugInfo(`❌ Erreur de débogage:\n${error.message}\n\n${error.stack}`);
                updateStatus('❌ Erreur lors du débogage', 'error');
            }
        }
        
        // Fonctions utilitaires
        function cleanupAfterLogout() {
            localStorage.removeItem('trsteam_api_token');
            currentToken = null;
            hideAuthSection();
            document.getElementById('gamesList').innerHTML = '<div class="message info">🔒 Déconnecté - veuillez vous authentifier</div>';
            document.getElementById('apiResponse').innerHTML = '';
            document.getElementById('debugSection').classList.add('hidden');
            showMessage('loginMessage', '✅ Déconnexion réussie', 'success');
            updateStatus('🔒 Déconnecté. Veuillez vous authentifier pour continuer.', 'info');
        }
        
        function showMessage(elementId, message, type = 'info') {
            const element = document.getElementById(elementId);
            element.className = `message ${type}`;
            element.innerHTML = message;
        }
        
        function showApiResponse(endpoint, response, type) {
            const container = document.getElementById('apiResponse');
            container.className = `message ${type}`;
            container.classList.remove('hidden');
            
            let html = `<strong>${endpoint}</strong><br>`;
            html += `<strong>Status:</strong> ${response.status || 'N/A'}<br>`;
            
            if (type === 'success') {
                html += `<strong>Données reçues:</strong> ${JSON.stringify(response.data).substring(0, 300)}${JSON.stringify(response.data).length > 300 ? '...' : ''}`;
            } else {
                html += `<strong>Erreur:</strong> ${response.data?.message || response.message || 'Erreur inconnue'}`;
            }
            
            container.innerHTML = html;
        }
    </script>
</body>
</html>
<template>
    <div class="app-container">
        <div class="card">
            <!-- Header -->
            <div class="header">
                <div>
                    <h1>🌐 Website Monitoring System</h1>
                    <p>Monitor and manage client websites easily</p>
                </div>
            </div>

            <!-- Client Selection -->
            <div class="form-group">
                <label>Select Client</label>

                <div class="select-wrapper">
                    <select v-model="selectedClient" class="custom-select">
                        <option value="">Choose a client</option>

                        <option
                            v-for="client in clients"
                            :key="client.id"
                            :value="client.id"
                        >
                            {{ client.email }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="loading">
                <div class="spinner"></div>
                <span>Loading websites...</span>
            </div>

            <!-- Empty State -->
            <div
                v-else-if="selectedClient && websites.length === 0"
                class="empty-state"
            >
                <img
                    src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png"
                    alt="No websites"
                />

                <h3>No Websites Found</h3>
                <p>This client has not added any websites yet.</p>
            </div>

            <!-- Website Cards -->
            <div v-else-if="websites.length" class="website-grid">
                <div
                    v-for="website in websites"
                    :key="website.id"
                    class="website-card"
                >
                    <div class="website-info">
                        <div class="website-icon">
                            🌍
                        </div>

                        <div class="website-content">
                            <h3>{{ getDomain(website.url) }}</h3>

                            <p>{{ website.url }}</p>
                        </div>
                    </div>

                    <div class="website-actions">
                        <button
                            class="visit-btn"
                            @click="openWebsite(website.url)"
                        >
                            Visit Website
                        </button>
                    </div>
                </div>
            </div>

            <!-- Initial State -->
            <div
                v-if="!selectedClient"
                class="welcome-state"
            >
                <img
                    src="https://cdn-icons-png.flaticon.com/512/2920/2920277.png"
                    alt="Welcome"
                />

                <h2>Welcome</h2>

                <p>
                    Select a client to view monitored websites.
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from "axios";
import { ref, onMounted, watch } from "vue";

const clients = ref([]);
const websites = ref([]);
const selectedClient = ref("");
const loading = ref(false);

onMounted(async () => {
    try {
        const response = await axios.get("/api/clients");

        clients.value = response.data;
    } catch (error) {
        console.error("Error fetching clients:", error);
    }
});

watch(selectedClient, async (id) => {
    if (!id) {
        websites.value = [];

        return;
    }

    loading.value = true;

    try {
        const response = await axios.get(
            `/api/clients/${id}/websites`
        );

        websites.value = response.data;
    } catch (error) {
        console.error("Error fetching websites:", error);
    } finally {
        loading.value = false;
    }
});

const openWebsite = (url) => {
    const confirmed = confirm(
        `You are about to visit:\n\n${url}\n\nContinue?`
    );

    if (confirmed) {
        window.open(url, "_blank");
    }
};

const getDomain = (url) => {
    try {
        return new URL(url).hostname;
    } catch {
        return url;
    }
};
</script>

<style scoped>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "Inter", sans-serif;
}

.app-container {
    min-height: 100vh;
    background: linear-gradient(
        135deg,
        #0f172a,
        #1e293b,
        #334155
    );
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.card {
    width: 100%;
    max-width: 950px;
    background: #ffffff;
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    margin: 0;
    font-size: 34px;
    font-weight: 700;
    color: #0f172a;
}

.header p {
    margin-top: 10px;
    color: #64748b;
    font-size: 16px;
}

.form-group {
    margin-bottom: 30px;
}

.form-group label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #334155;
}

.select-wrapper {
    position: relative;
}

.custom-select {
    width: 100%;
    padding: 15px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    font-size: 15px;
    background: #f8fafc;
    transition: all 0.3s ease;
    outline: none;
}

.custom-select:focus {
    border-color: #3b82f6;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
}

.loading {
    display: flex;
    align-items: center;
    gap: 12px;
    justify-content: center;
    padding: 40px 0;
    color: #475569;
    font-weight: 500;
}

.spinner {
    width: 24px;
    height: 24px;
    border: 3px solid #cbd5e1;
    border-top: 3px solid #2563eb;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    100% {
        transform: rotate(360deg);
    }
}

.website-grid {
    display: grid;
    gap: 20px;
}

.website-card {
    background: #f8fafc;
    border-radius: 18px;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.website-card:hover {
    transform: translateY(-4px);
    border-color: #bfdbfe;
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.12);
}

.website-info {
    display: flex;
    align-items: center;
    gap: 18px;
}

.website-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    background: linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 28px;
    color: white;
}

.website-content h3 {
    margin: 0;
    color: #0f172a;
    font-size: 18px;
}

.website-content p {
    margin-top: 6px;
    color: #64748b;
    font-size: 14px;
    word-break: break-all;
}

.visit-btn {
    background: linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );
    border: none;
    color: white;
    padding: 12px 20px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.visit-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
}

.empty-state,
.welcome-state {
    text-align: center;
    padding: 50px 20px;
}

.empty-state img,
.welcome-state img {
    width: 140px;
    margin-bottom: 20px;
    opacity: 0.85;
}

.empty-state h3,
.welcome-state h2 {
    color: #0f172a;
    margin-bottom: 10px;
}

.empty-state p,
.welcome-state p {
    color: #64748b;
}

@media (max-width: 768px) {
    .website-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }

    .visit-btn {
        width: 100%;
    }

    .header h1 {
        font-size: 28px;
    }
}
</style>

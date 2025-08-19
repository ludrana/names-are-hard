import {createRouter, createWebHistory} from 'vue-router'
import IndexView from "@/views/IndexView.vue";
import LoginView from '@/views/LoginView.vue';
import SignUpView from '@/views/SignUpView.vue';
import DashboardView from "@/views/DashboardView.vue";
import EditorView from "@/views/EditorView.vue";

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/',
            name: 'home',
            component: IndexView,
            meta: {
                title: "The Greatest Mindmapping Software Ever",
            }
        },
        {
            path: '/login',
            name: 'login',
            component: LoginView,
            meta: {
                title: "Login | The Greatest Mindmapping Software Ever",
            }
        },
        {
            path: '/sign-up',
            name: 'sign-up',
            component: SignUpView,
            meta: {
                title: "Sign Up | The Greatest Mindmapping Software Ever",
            }
        },
        {
            path: '/dashboard',
            name: 'dashboard',
            component: DashboardView,
            meta: {
                title: "Home | The Greatest Mindmapping Software Ever",
            }
        },
        {
            path: '/editor/:id',
            name: 'editor',
            component: EditorView,
            meta: {
                title: "Mindmap | The Greatest Mindmapping Software Ever",
            }
        },
    ],
})

export default router

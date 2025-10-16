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
                title: "names are hard",
            }
        },
        {
            path: '/login',
            name: 'login',
            component: LoginView,
            meta: {
                title: "Login | names are hard",
            }
        },
        {
            path: '/sign-up',
            name: 'sign-up',
            component: SignUpView,
            meta: {
                title: "Sign Up | names are hard",
            }
        },
        {
            path: '/dashboard',
            name: 'dashboard',
            component: DashboardView,
            meta: {
                title: "Home | names are hard",
            }
        },
        {
            path: '/editor/:id',
            name: 'editor',
            component: EditorView,
            meta: {
                title: "Mindmap | names are hard",
            }
        },
    ],
})

export default router

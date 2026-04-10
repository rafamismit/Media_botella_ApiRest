import { Category } from "@/interfaces/Category";

const API_URL = "http://3.133.195.1/api";   // <<--- tu backend en AWS

export default class CategoryService {

    async index(): Promise<Category[]> {
        try {
            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/category/index`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async register(name: string): Promise<Category> {
        try {
            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/category/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ name })
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async findCategory(id: string): Promise<Category> {
        try {
            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/category/edit/${id}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async update(category: Category): Promise<Category> {
        try {
            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/category/update/${category.id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ name: category.name })
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async destroy(id: number): Promise<Category> {
        try {
            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/category/delete/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }
}

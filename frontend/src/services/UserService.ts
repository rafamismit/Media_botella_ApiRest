import { User } from "@/interfaces/User";

const API_URL = "http://3.133.195.1/api";

export default class UserService {
    
    async index(): Promise<User[]> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/users/index`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            const list: User[] = await response.json();

            if (list[0]?.message === 'No hay usuarios registrados') {
                return [];
            }

            return list;
            
        } catch (error) {
            throw error;
        }
    }

    async getRoleUser(): Promise<User> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/users/user`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });
    
            const data = await response.json();
            return data;

        } catch (error) {
            throw error;
        }
    }

    async updatePassword(current_password: string, new_password: string, confirm_password: string): Promise<User> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/users/update/password`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    current_password,
                    new_password,
                    confirm_password
                })
            });

            const data = await response.json();
            console.log(data);
            return data;
            
        } catch (error) {
            throw error;
        }
    }

    async updatePhone(phone: string): Promise<User> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/users/update/phone`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    phone
                })
            });

            const data = await response.json();
            console.log(data);
            return data;
            
        } catch (error) {
            throw error;
        }
    }
}

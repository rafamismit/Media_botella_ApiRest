import { Auth } from "@/interfaces/Auth";

export default class AuthService {

    async login(email: string, password: string): Promise<Auth> {
        try {

            const response = await fetch('http://3.133.195.1/api/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept': 'application/json' 
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });
            
            const data = await response.json();

            const token = data.access_token;

            localStorage.setItem('auth_token', token);

            return data;

        } catch (error) {
            throw error;
        }
    }


    async register(name: string, email: string, password: string, phone: string): Promise<Auth> {
        try {

            const response = await fetch('http://3.133.195.1/api/auth/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    password: password,
                    phone: phone
                })
            })

            const data = await response.json();
            
            const token = data.access_token;

            localStorage.setItem('auth_token', token);

            return data;

        } catch (error) {
            throw error;
        }
    }


    async logout(): Promise<Auth> {

        const token = localStorage.getItem('auth_token');
        
        console.log(token);
        const response = await fetch('http://3.133.195.1/api/auth/logout', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
    
        if (response.ok) {
            
            localStorage.removeItem('auth_token');

            const data = await response.json();

            return data;

        } else {
            throw new Error('Error al intentar cerrar sesión');
        }
    }
}

import { Cart } from "@/interfaces/Cart";

export default class CartService {

    async index(): Promise<Cart[]> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch('http://3.133.195.1/api/cart/index', {
                method: 'GET',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'Authorization' : `Bearer ${token}`
                }
            });
        
            const list: Cart[] = await response.json();

            if (list[0]?.message === 'No se encontraron productos') {
                return []; 
            }

            return list; 

        } catch (error) {
            throw error;
        }
    }

    async registerProduct(id_product:number, quantity:number, id_purchasing:number): Promise<Cart> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch('http://3.133.195.1/api/cart/register', {
                method: 'POST',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'Authorization' : `Bearer ${token}`
                },
                body: JSON.stringify({
                    id_product,
                    quantity,
                    id_purchasing
                })
            });

            const data = await response.json();
            
            return data;

        } catch (error) {
            throw error;
        }
    }

    async update(quantity:number, id:number): Promise<Cart> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`http://3.133.195.1/api/cart/update/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'Authorization' : `Bearer ${token}`
                },
                body: JSON.stringify({
                    quantity
                })
            });

            const data = await response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }

    async destroy(id: number): Promise<Cart> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`http://3.133.195.1/api/cart/delete/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'Authorization' : `Bearer ${token}`
                }
            });

            const data = await response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }
}

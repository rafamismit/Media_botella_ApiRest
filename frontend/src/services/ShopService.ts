import { Shop } from "@/interfaces/Shop";

const API_URL = "http://3.133.195.1/api";

export default class ShopService {

    async index(): Promise<Shop[]> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/purchase/index-products`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            const list: Shop[] = await response.json();

            return list;

        } catch (error) {
            throw error;
        }
    }

    async findProduct(id: string): Promise<Shop> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/purchase/shopProduct/${id}`, {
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
}

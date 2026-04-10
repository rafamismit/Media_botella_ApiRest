import { Product } from "@/interfaces/Product";

const API_URL = "http://3.133.195.1/api";

export default class ProductService {

    async index(): Promise<Product[]> {
        try {

            const token = localStorage.getItem('auth_token'); 

            const response = await fetch(`${API_URL}/product/index`, {
                method: 'GET',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            const list: Product[] = await response.json();

            return list;

        } catch (error) {
            throw error;
        }
    }

    async register(name:string, code:string, description:string, id_category:number, img:File): Promise<Product> {
        try {

            const token = localStorage.getItem('auth_token'); 

            const formData = new FormData();
            formData.append('name', name);
            formData.append('code', code);
            formData.append('description', description);
            formData.append('img', img); 
            formData.append('id_category', id_category.toString());

            const response = await fetch(`${API_URL}/product/register`, {
                method: 'POST',
                headers: {
                    'Accept' : 'application/json',
                    'Authorization' : `Bearer ${token}`
                },
                body: formData 
            });

            const data = await response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }

    async findProduct(id: string): Promise<Product> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/product/edit/${id}`, {
                method: 'GET',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            const data = await response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }

    async update(formData: FormData, id_product:number): Promise<Product> {
        try {

            const token = localStorage.getItem('auth_token'); 

            const response = await fetch(`${API_URL}/product/update/${id_product}`, {
                method: 'POST',
                headers: {
                    'Accept' : 'application/json',
                    'Authorization' : `Bearer ${token}`
                },
                body: formData
            });

            const data = await response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }

    async destroy(id:number): Promise<Product> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/product/delete/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'Authorization' : `Bearer ${token}`
                }
            });

            const data = response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }
}

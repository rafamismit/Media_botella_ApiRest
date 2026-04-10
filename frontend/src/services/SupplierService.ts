import { Category } from "@/interfaces/Category";
import { Product } from "@/interfaces/Product";
import { Supplier } from "@/interfaces/Supplier";

const API_URL = "http://3.133.195.1/api";

export default class SupplierService {

    async index(): Promise<Supplier[]> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/supplier/index`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            const List: Supplier[] = await response.json();

            return List;

        } catch (error) {
            throw error;
        }
    }

    async register(name: string, address: string, phone: string): Promise<Supplier> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/supplier/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    name: name,
                    address: address,
                    phone: phone
                })
            });

            const data = await response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }

    async findSupplier(id: string): Promise<Supplier> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/supplier/edit/${id}`, {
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

    async update(supplier: Supplier): Promise<Supplier> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/supplier/update/${supplier.id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    name: supplier.name,
                    address: supplier.address,
                    phone: supplier.phone
                })
            });

            const data = await response.json();

            return data;

        } catch (error) {
            throw error;
        }
    }

    async destroy(id: number): Promise<Supplier> {
        try {

            const token = localStorage.getItem('auth_token');

            const response = await fetch(`${API_URL}/supplier/delete/${id}`, {
                method: 'DELETE',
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

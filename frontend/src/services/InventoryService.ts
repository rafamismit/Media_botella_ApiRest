import { Inventory } from "@/interfaces/Inventory";

const API_URL = "http://3.133.195.1/api";   // <--- Tu backend en AWS

export default class InventoryService {

    async index(): Promise<Inventory[]> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/purchase/index`, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async register(
        quantity: number,
        price: number,
        type: string,
        id_product: number,
        id_supplier: number
    ): Promise<Inventory> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/purchase/register`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                },
                body: JSON.stringify({
                    quantity,
                    price,
                    type,
                    id_product,
                    id_supplier
                })
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async findPurchase(id: string): Promise<Inventory> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/purchase/edit/${id}`, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async update(compra: Inventory): Promise<Inventory> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/purchase/update/${compra.id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                },
                body: JSON.stringify({
                    quantity: compra.quantity,
                    price: compra.price,
                    type: compra.type,
                    id_product: compra.id_product,
                    id_supplier: compra.id_supplier
                })
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }

    async destroy(id: number): Promise<Inventory> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/purchase/delete/${id}`, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            });

            return await response.json();
        } catch (error) {
            throw error;
        }
    }
}

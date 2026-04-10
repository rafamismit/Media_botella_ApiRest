import { Order } from "@/interfaces/Order";

const API_URL = "http://3.133.195.1/api";

export default class OrderService {

    async index(): Promise<Order[]> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/order/index`, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            });

            const list: Order[] = await response.json();

            // Evita error si array está vacío
            if (!list || list.length === 0) return [];

            if (list[0].message && list[0].message === "No se encontraron ordenes") {
                return [];
            }

            return list;

        } catch (error) {
            console.error("Error en index:", error);
            throw error;
        }
    }

    async indexUser(): Promise<Order[]> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/order/index-user`, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            });

            const list: Order[] = await response.json();

            if (!list || list.length === 0) return [];

            if (list[0].message && list[0].message === "No se encontraron ordenes") {
                return [];
            }

            return list;

        } catch (error) {
            console.error("Error en indexUser:", error);
            throw error;
        }
    }

    async register(total: number, delivery_address: string): Promise<Order> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/order/register`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                },
                body: JSON.stringify({
                    total: total,
                    delivery_address: delivery_address
                })
            });

            const data = await response.json(); // ← aquí faltaba await

            return data;

        } catch (error) {
            console.error("Error en register:", error);
            throw error;
        }
    }

    async update(id: number, status: string): Promise<Order> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/order/update/${id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                },
                body: JSON.stringify({
                    status: status
                })
            });

            const data = await response.json();

            return data;

        } catch (error) {
            console.error("Error en update:", error);
            throw error;
        }
    }
}

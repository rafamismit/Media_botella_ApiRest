import { OrderDetail } from "@/interfaces/OrderDetail";

const API_URL = "http://3.133.195.1/api";

export default class OrderDetailService {

    async detailProducts(id: string): Promise<OrderDetail[]> {
        try {
            const token = localStorage.getItem("auth_token");

            const response = await fetch(`${API_URL}/order/index-detail/${id}`, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            });

            const list: OrderDetail[] = await response.json();

            // Evita error si viene un array vacío
            if (!list || list.length === 0) {
                return [];
            }

            // Evita error si no existe list[0].message
            if (list[0].message && list[0].message === "No hay detalles que mostrar") {
                return [];
            }

            return list;

        } catch (error) {
            console.error("Error en detailProducts:", error);
            throw error;
        }
    }
}

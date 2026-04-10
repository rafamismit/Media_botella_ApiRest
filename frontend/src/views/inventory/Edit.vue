<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/purchase/index">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Editar Compra</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
            <ion-row>
                <ion-col>
                    <ion-item>
                        <ion-label><strong>Producto:</strong></ion-label>
                        <ion-select v-model="compra.id_product" interface="popover" placeholder="Seleccione" class="custom-select">
                            <ion-select-option v-for="producto in productos" :key="producto.id" :value="producto.id">
                                {{ producto.name }}
                            </ion-select-option>
                        </ion-select>
                    </ion-item>
                    <br>
                    <ion-item>
                        <ion-label><strong>Proveedor:</strong></ion-label>
                        <ion-select v-model="compra.id_supplier" interface="popover" placeholder="Seleccione" class="custom-select">
                            <ion-select-option v-for="proveedor in proveedores" :key="proveedor.id" :value="proveedor.id">
                                {{ proveedor.name }}
                            </ion-select-option>
                        </ion-select>
                    </ion-item>             
                    <br><br>
                    <ion-input v-model="compra.quantity" class="custom-input" label="Cantidad" label-placement="stacked" fill="outline"
                        shape="round" :clear-input="true" placeholder="Cantidad" type="number"></ion-input>
                    <br>
                    <ion-input v-model="compra.price" class="custom-input" label="Precio" label-placement="stacked" fill="outline"
                        shape="round" :clear-input="true" placeholder="Precio" type="number"></ion-input>
                    <br>
                    <ion-item>
                        <ion-label><strong>Tipo de Precio:</strong></ion-label>
                        <ion-select v-model="compra.type" interface="popover" placeholder="Seleccione" class="custom-select">
                            <ion-select-option value="normal">Normal</ion-select-option>
                            <ion-select-option value="oferta">Oferta</ion-select-option>
                        </ion-select>
                    </ion-item>
                    <br><br>
                    <ion-button shape="round" class="custom-button" expand="block" @click="update">
                        <ion-icon slot="start" :icon="createOutline"></ion-icon>
                        Guardar Cambios
                    </ion-button>
                </ion-col>
            </ion-row>

            <ion-toast
            :is-open="showToast"
            :message="toastMessage"
            duration="2000"
            @did-dismiss="showToast = false"
            ></ion-toast>
            </ion-grid>
        </ion-content>

    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonHeader, IonToolbar, IonButtons, IonTitle, IonContent, IonToast,
    IonGrid, IonRow, IonCol, IonInput, IonButton, IonIcon, IonSelect, IonSelectOption, 
    IonLabel, IonItem
 } from '@ionic/vue';
import { arrowBackOutline, createOutline } from 'ionicons/icons';
import { onMounted, ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { Product } from '@/interfaces/Product';
import { Supplier } from '@/interfaces/Supplier';
import { Inventory } from '@/interfaces/Inventory';
import InventoryService from '@/services/InventoryService';
import ProductService from '@/services/ProductService';
import SupplierService from '@/services/SupplierService';

// Instancias
const route = useRoute();
const router = useRouter();
const inventoryService = new InventoryService();
const supplierService = new SupplierService();
const productService = new ProductService();

// Listas de productos y proveedores
const productos = ref<Product[]>([]);
const proveedores = ref<Supplier[]>([]);

// Objeto de la compra obtenida por id
const compra = ref<Inventory>({
    id:0, quantity:0, price:0, type:'', id_product:0, id_supplier:0,
    product: { id:0, name:'', img:'' },
    supplier: { id:0, name:'' }
});

// Mensajes
const showToast = ref(false);
const toastMessage = ref('');

onMounted(() => {
    getSuppliers();
    getProducts();
    loadPurchase();
})

const getSuppliers = async () => {
    
    proveedores.value = await supplierService.index();
}

const getProducts = async () => {

    productos.value = await productService.index();
}

const loadPurchase = async () => {
    try {

        const id = route.params.id as string;
        compra.value = await inventoryService.findPurchase(id);

        } catch (error) {

        console.log(error);
    }
}

const update = async () => {
    if (!compra.value.quantity || !compra.value.price || !compra.value.type || 
        !compra.value.id_product || !compra.value.id_supplier) {

        toastMessage.value = 'Todos los campos son requeridos';
        showToast.value = true;

        return;
    }

    const response = await inventoryService.update(compra.value);

    if (response.message === 'success') {

        toastMessage.value = 'Compra actualizada con exito';
        showToast.value = true;

        router.push({ path: '/purchase/index' });
    } else {

        toastMessage.value = 'Error al actualizar la compra';
        showToast.value = true;
    }
}
</script>

<style scoped>
ion-grid{
    margin-top: 50px;
}

ion-toolbar {
    --background: #640b8d; 
    --color: white; 
}

.custom-input {
    --highlight-color-focused:  #640b8d; 
    --border-color: grey; 
}

.custom-button{
  --background: #640b8d;
}

.custom-select {
    margin: 0 auto;
    display: block;
    text-align: center;
    max-width: 300px; 
}
</style>
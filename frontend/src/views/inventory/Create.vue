<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/purchase/index">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Nueva Compra</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
            <ion-row>
                <ion-col>
                    <ion-item>
                        <ion-label><strong>Producto:</strong></ion-label>
                        <ion-select v-model="id_product" interface="popover" placeholder="Seleccione" class="custom-select">
                            <ion-select-option v-for="producto in productos" :key="producto.id" :value="producto.id">
                                {{ producto.name }}
                            </ion-select-option>
                        </ion-select>
                    </ion-item>
                    <br>
                    <ion-item>
                        <ion-label><strong>Proveedor:</strong></ion-label>
                        <ion-select v-model="id_supplier" interface="popover" placeholder="Seleccione" class="custom-select">
                            <ion-select-option v-for="proveedor in proveedores" :key="proveedor.id" :value="proveedor.id">
                                {{ proveedor.name }}
                            </ion-select-option>
                        </ion-select>
                    </ion-item>             
                    <br><br>
                    <ion-input v-model="quantity" class="custom-input" label="Cantidad" label-placement="stacked" fill="outline"
                        shape="round" :clear-input="true" placeholder="Cantidad" type="number"></ion-input>
                    <br>
                    <ion-input v-model="price" class="custom-input" label="Precio" label-placement="stacked" fill="outline"
                        shape="round" :clear-input="true" placeholder="Precio" type="number"></ion-input>
                    <br>
                    <ion-item>
                        <ion-label><strong>Tipo de Precio:</strong></ion-label>
                        <ion-select v-model="type" interface="popover" placeholder="Seleccione" class="custom-select">
                            <ion-select-option value="normal">Normal</ion-select-option>
                            <ion-select-option value="oferta">Oferta</ion-select-option>
                        </ion-select>
                    </ion-item>
                    <br><br>
                    <ion-button shape="round" class="custom-button" expand="block" @click="register">
                        <ion-icon slot="start" :icon="pushOutline"></ion-icon>
                        Registrar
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
import { IonPage, IonHeader, IonToolbar, IonButtons, IonItem, IonTitle, IonContent, IonToast,
    IonGrid, IonRow, IonCol, IonInput, IonButton, IonIcon, IonSelect, IonSelectOption, IonLabel
 } from '@ionic/vue';
import { arrowBackOutline, pushOutline } from 'ionicons/icons';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { Product } from '@/interfaces/Product';
import { Supplier } from '@/interfaces/Supplier';
import { Inventory } from '@/interfaces/Inventory';
import InventoryService from '@/services/InventoryService';
import ProductService from '@/services/ProductService';
import SupplierService from '@/services/SupplierService';

// Instancias
const router = useRouter();
const inventoryService = new InventoryService();
const supplierService = new SupplierService();
const productService = new ProductService();

// V-Models
const quantity = ref<number | undefined>();
const price = ref<number| undefined>();
const type = ref('');
const id_product = ref<number>(0);
const id_supplier = ref<number>(0);

// Listas de productos y proveedores
const productos = ref<Product[]>([]);
const proveedores = ref<Supplier[]>([]);

// Mensajes
const showToast = ref(false);
const toastMessage = ref('');

onMounted(() => {
    getSuppliers();
    getProducts();
})

const getSuppliers = async () => {
    
    proveedores.value = await supplierService.index();
}

const getProducts = async () => {

    productos.value = await productService.index();
}

const register = async () => {

    if (!quantity.value || !price.value || !type.value || !id_product.value || !id_supplier.value) {

        toastMessage.value = 'Todos los campos son requeridos';
        showToast.value = true;

        return;
    }

    const response = await inventoryService.register(quantity.value, price.value, type.value, id_product.value, id_supplier.value);

    if (response.message === 'success') {

        toastMessage.value = 'Compra registrada con exito';
        showToast.value = true;

        router.push({ path: '/purchase/index' });
        return;
    }

    toastMessage.value = 'Error al registrar la compra';
    showToast.value = true;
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
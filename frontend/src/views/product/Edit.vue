<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/product/index">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Editar Producto</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
                <ion-row>
                    <ion-col>
                        <ion-input v-model="product.name" class="custom-input" label="Nombre" label-placement="stacked" fill="outline"
                            shape="round" :clear-input="true" placeholder="Nombre" type="text"></ion-input>
                        <br>
                        <ion-input v-model="product.code" class="custom-input" label="SKU" label-placement="stacked" fill="outline"
                            shape="round" :clear-input="true" placeholder="SKU" type="text"></ion-input>
                        <br>
                        <ion-input v-model="product.description" class="custom-input" label="Descripcion" label-placement="stacked" fill="outline"
                            shape="round" :clear-input="true" placeholder="Descripcion" type="text"></ion-input>
                        <br>
                        <ion-item>
                            <ion-label><strong>Categoria:</strong></ion-label>
                            <ion-select v-model="product.category.id" interface="popover" placeholder="Seleccione">
                                <ion-select-option v-for="category in categorias" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </ion-select-option>
                            </ion-select>
                        </ion-item>
                        <br>
                        <ion-item>
                            <ion-label style="margin-right: 57px;"><strong>Imagen:</strong></ion-label>
                            <input 
                            type="file" 
                            accept="image/*" 
                            @change="saveImg" 
                            class="custom-input"
                            />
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
import { IonPage, IonHeader, IonToolbar, IonButtons, IonItem, IonTitle, IonContent, IonToast,
    IonGrid, IonRow, IonCol, IonInput, IonButton, IonIcon, IonSelect, IonSelectOption, IonLabel
 } from '@ionic/vue';
import { arrowBackOutline, createOutline, pushOutline } from 'ionicons/icons';
import { onMounted, ref } from 'vue';
import { Category } from '@/interfaces/Category';
import { useRouter, useRoute } from 'vue-router';
import CategoryService from '@/services/CategoryService';
import ProductService from '@/services/ProductService';
import { Product } from '@/interfaces/Product';

const router = useRouter();
const route = useRoute();
const categoryService = new CategoryService();
const productService = new ProductService();

const categorias = ref<Category[]>([]);
const product = ref<Product>({id:0, name:'', code:'', description:'', id_category:0, img:'', category:{ id:0, name:'' }});

const img = ref<File | null>(null);
 
const showToast = ref(false);
const toastMessage = ref('');

onMounted(() => {
    getCategories();
    loadProducto();
})

const saveImg = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        img.value = target.files[0]; 
    }
};

const getCategories = async () => {
    try {

        categorias.value = await categoryService.index();

    } catch (error) {

        console.log(error);
    }
}

const loadProducto = async () => {
    try {

        const id = route.params.id as string;
        product.value = await productService.findProduct(id);

        } catch (error) {

        console.log(error);
    }
}

const update = async () => {

    if (!product.value.name || !product.value.code || !product.value.description || 
        !product.value.category.id || !img.value) {
        
        toastMessage.value = 'Todos los campos son obligatorios';
        showToast.value = true;
        return;
    }

    const id_product = product.value.id;

    const formData = new FormData();
    formData.append('name', product.value.name);
    formData.append('code', product.value.code);
    formData.append('description', product.value.description);
    formData.append('img', img.value); 
    formData.append('id_category', product.value.category.id.toString());

    const response = await productService.update(formData, id_product)

    if (response.message === 'success') {

        toastMessage.value = 'Producto actualizado con exito';
        showToast.value = true;
        router.push({ path: '/product/index'});

    } else {

        toastMessage.value = 'Error al actualizar el producto';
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
</style>
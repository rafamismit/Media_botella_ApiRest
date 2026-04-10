<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/product/index">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Nuevo Producto</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
            <ion-row>
                <ion-col>
                    <ion-input v-model="name" class="custom-input" label="Nombre" label-placement="stacked" fill="outline"
                        shape="round" :clear-input="true" placeholder="Nombre" type="text"></ion-input>
                    <br>
                    <ion-input v-model="code" class="custom-input" label="SKU" label-placement="stacked" fill="outline"
                        shape="round" :clear-input="true" placeholder="SKU" type="text"></ion-input>
                    <br>
                    <ion-input v-model="description" class="custom-input" label="Descripcion" label-placement="stacked" fill="outline"
                        shape="round" :clear-input="true" placeholder="Descripcion" type="text"></ion-input>
                    <br>
                    <ion-item>
                        <ion-label><strong>Categoria:</strong></ion-label>
                        <ion-select v-model="id_category" interface="popover" placeholder="Seleccione">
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
import { IonPage, IonHeader, IonToolbar, IonButtons, IonBackButton, IonTitle, IonContent, IonToast,
    IonGrid, IonRow, IonCol, IonInput, IonButton, IonIcon, IonSelect, IonSelectOption
 } from '@ionic/vue';
import { arrowBackOutline, pushOutline } from 'ionicons/icons';
import { onMounted, ref } from 'vue';
import { Category } from '@/interfaces/Category';
import { useRouter } from 'vue-router';
import CategoryService from '@/services/CategoryService';
import ProductService from '@/services/ProductService';

const router = useRouter();
const categoryService = new CategoryService();
const productService = new ProductService();

const categorias = ref<Category[]>([]);

const name = ref('');
const code = ref('');
const description = ref('');
const id_category = ref<number>(0);
const img = ref<File | null>(null);
 
const showToast = ref(false);
const toastMessage = ref('');

onMounted(() => {
    getCategories();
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

const register = async () => {
    
    if (!name.value || !code.value || !description.value || !id_category.value || !img.value) {

        toastMessage.value = 'Todos los campos son requeridos';
        showToast.value = true;

        return;
    }

    const response = await productService.register(name.value, code.value, description.value, id_category.value, img.value);
    
    if (response.message === 'success') {

        toastMessage.value = 'Producto registrado exitosamente';
        showToast.value = true;

        router.push({ path: '/product/index'});

    } else {

        toastMessage.value = 'Error al registrar el producto';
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
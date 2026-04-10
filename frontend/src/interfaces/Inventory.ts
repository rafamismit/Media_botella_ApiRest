export interface Inventory {
    'id': number, 
    'quantity': number, 
    'price': number, 
    'type':string, 
    'id_product': number, 
    'id_supplier': number

    'product': {
        'id': number, 
        'name': string,
        'img': string 
    }

    'supplier': {
        'id': number,
        'name': string
    }

    'message'?: string
}
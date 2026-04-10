export interface Shop {
    'id': number, 
    'quantity': number, 
    'price': number, 
    'type':string, 
    'id_product': number, 
    'id_supplier': number

    'product': {
        'id': number, 
        'name': string, 
        'code': string, 
        'description': string, 
        'img': string, 
        'id_category': number,
        'category': {
            'id': number,
            'name': string
        }
    }
}
export interface Product {
    'id': number, 
    'name': string, 
    'code': string, 
    'description': string, 
    'img': string, 
    'id_category': number

    'category': {
        'id': number,
        'name': string
    }
    
    'message'?: string
}
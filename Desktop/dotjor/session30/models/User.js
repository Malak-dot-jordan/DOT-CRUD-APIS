const mongoose =require("mongoose");
 const bcrypt=require("bcrypt");
const userSchema = new mongoose.Schema({

firstName:{type:String,required:true},
lastName:{type:String,required:true},
email:{type:String,required:true,unique:true},
password:{type:String,required:true},
isDeleted:{type:Boolean,default:false},
//adding new features based on relational
item:[{type:mongoose.Schema.Types.ObjectId,ref:"Post"}],
role:{type:mongoose.Schema.Types.ObjectId,ref:"Role"}
},{timestamps:true})
 


//middleware
userSchema.pre("save",async function(next){
this.password=await bcrypt.hash(this.password,10);
   })

userSchema.post("find",function(next){
console.log("post find called");
})
userSchema.methods.comparePassword=async function(password){
return await bcrypt.compare(password,this.password);
}

//static method
userSchema.statics.getInfo
= function(email){
    return this.findOne({email});
}

userSchema.methods.getEmail=function(){
return this.email;

}


module.exports=mongoose.model("User",userSchema);

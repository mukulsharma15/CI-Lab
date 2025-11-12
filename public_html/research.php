
<?php $title = 'Computational Intelligence Lab' ; ?>

<?php include('templates/header.php'); ?>
   
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 page_content_body">
        
              <div class="col-md-9 col-sm-8 col-xs-12 ">

                <div class="home_page_highlighted">
					<div class="hi_title">
					  <h4><b>Research Activities</b></h4>
					</div>
					<p align="justify">We are trying our best to investigate challenging research issues in the area of Computational Intelligence.  Our current research objectives are briefly explained below.</p>
				</div>


		  	<div class="highlighted_body_left">
                <div class="hi_title">
                  <h2>Higher Order Uncertainty Modelling</h2>
                </div>
				<p align="justify">Uncertainty is a phenomenon which transpires when the information about a feature or characteristics of an object is either incomplete or imprecise. It arises in almost all stochastic situations, future event predictions, physical measurements, and many other decision making processes. The uncertainty associated with the measurement and behaviour of information can easily be handled by fuzzy sets, a concept given by Prof. L. Zadeh in 1965. They help in decision making process of a system by mapping uncertainties in some mathematical form. Fuzzy sets (type-1 fuzzy sets) can easily model uncertainty and imprecision in a data set, which is generally not possible using classical set theory. Hence, the notion of designing the degree of belief in the form of membership function becomes prominent. This gives more flexibility to the users to effectively analyze the problems and come out with some certain results. However, the membership functions of type-1 fuzzy sets are crisp in nature and they are not able to model uncertainties properly.  This is because different designers may suggest different membership functions for the same uncertain parameters, and accordingly there arises interpretability or accuracy issues. To overcome the interpretability issues, recently the concept of higher order uncertainty modeling has become popular, and it can be properly modelled with the help of type-n (n > 1) fuzzy sets, a concept also introduced by Prof. Zadeh in 1975.  Higher order uncertainties are prevalent in almost all real-world application domains. Our research targets the higher order uncertainty modeling in a number of important domains including task scheduling in real-time systems, reliability-redundancy allocation, deep learning, big data analytics, and general decision making problems. </p> 			
			</div>

			
	       <div class="highlighted_body_left">
                <div class="hi_title">
                  <h2>Computing with Words and Applications </h2>
                </div>  
				<p align="justify">Human beings understand and interpret linguistic information. Therefore any system processing linguistic information uses the methodology of Computing with Words (CWW). CWW was proposed by Prof. Zadeh and has been put to use in a number of application domains including group decision making, investment decision making, design of weapon evaluation systems, etc. It provides unique one-to-one mapping from linguistic to numeric information and vice-versa so that it can be processed by any computing machine. The linguistic information is best modelled by the fuzzy sets due to the presence of inherent vagueness in linguistic terms. There are different CWW approaches based on different types of fuzzy sets considered for modeling linguistic information. We have already used CWW to design a user satisfaction aware power management policy for battery operated devices, called “Perceptual Computer Power Management Approach (Per-C PMA)” that have achieved significant reduction in power consumption without affecting user satisfactions in comparison to other existing power saving schemes, such as ON-DEMAND and HAPPE. Our proposed Per-C PMA is the first such application of CWW on any hardware platform and its binary code is freely available for scientific and academic usage through the webpage: http://sau.ac.in/~cilab/. Other areas of our investigations for CWW-based solutions are power saving schemes for handheld battery powered devices, multi-objective linguistic optimization problems (MOLOPs), processor scheduling problems, and health monitoring etc. </p>			
			</div>
			
			  <div class="highlighted_body_left">
                <div class="hi_title">
                  <h2>Evolutionary Optimization and Applications </h2>
                </div>  
				<p align="justify">Many real-world problems are unstructured in nature that are difficult to model as they require inclusion of several factors which makes the problems complex and intractable bringing up many exacting combinations. Such problems can be formulated as optimization or search problems where one tries to minimize or maximize the objective(s) associated with them. In Computer Science, search algorithms describe an optimization problem in terms of search for the best solution, where the search-space consists of all possible solutions to the problem, and a point in that space states a solution. There are many types of search algorithms in existence, of which evolutionary algorithms (EAs) based search techniques are recent and rapidly growing sub-set of optimization methods. EAs constitutes of various stochastic optimization techniques inspired by natural evolution process and are studied by artificial intelligence and computer science communities to design artificial system software that retains the robustness of natural systems. Many real-world engineering problems have been identified bearing several natures as of static, dynamic, multi-objective, multi-factorial and/or bi-level optimization. EAs have been widely used as an efficient computational tool to model the solution methods as any problem can be modelled to solve according to their principles.  Our studies focus on formalization and developing EA based solution techniques for some of the demanding optimization problems, such as energy efficient scheduling, resource allocation, multi-robot coalition and routing circuit design.</p>				
			</div>
			
			  <div class="highlighted_body_left">
                <div class="hi_title">
                  <h2>Transfer Learning and Applications   </h2>
                </div>  
				<p align="justify">Transfer learning (a.k.a. life-long learning, learning to learn, multi-task learning, meta-learning, domain adaptation) is a rising problem in machine learning domain which applies the learning from one domain to another domain. In other words, it is transferal of knowledge from one domain to another. It is inspired from human behavior which effectively reuses and repurposes the information at learning stage. Humans are very advanced creatures which are adapted to learn from dynamic environment. They don’t need to start from scratch. Knowledge acquired from one domain or subject may be used for predicting in other domains. Transfer learning is not at all similar to machine, as it is capable of handling the situation where both training and testing data sets may not have same distribution. One of our research objectives is to analyze and suitably enhance various machine learning techniques, like artificial neural network, extreme learning machines (ELM), and support vector machines (SVM), etc. for better accuracy and cross domain predictions. We are mainly focusing on the following areas: (i) Macroeconomics and financial data analysis, e.g. GDP prediction of a country, bank failure estimation, etc., (ii) Text data analysis, and (iii) Image processing.</p>			
			</div>
		
			
			<button onclick="topFunction()" id="myBtn" title="Go to top">Top</button><script>window.onscroll = function() {scrollFunction()};</script>
    				
        </div>

              <div class="col-md-3 col-sm-4 col-xs-12 ">

                <?php include('templates/right_side_bar.php'); ?>

              </div>
          </div>
      </div>
    </div>
  </div>



<?php include('templates/footer.php'); ?>
